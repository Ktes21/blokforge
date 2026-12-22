<?php

namespace BlokForge\Blocks\Editor;

use BlokForge\Blocks\Events\BlocksSynced;
use BlokForge\Blocks\Forms\FormsRegistry;
use BlokForge\Blocks\Registry\BlockRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

/**
 * Block editor: list of block cards (content + live preview), add modal,
 * drag order, duplicate, enable/disable, collapse. Behaviour lives only
 * in the package; projects cannot override the editor.
 *
 * Save = schema-driven sync (SchemaSync). Hard rules from the package
 * contract:
 * - blocks of a type the registry does not know are NEVER deleted or
 *   rewritten — they stay in the table and in the list untouched;
 * - a block whose stored `_v` is newer than the definition's version is
 *   not editable and is preserved as-is.
 */
class EditorController extends Controller
{
    public function __construct(
        private BlockRegistry $registry,
        private SchemaSync $sync,
        private FormsRegistry $forms,
    ) {}

    public function edit(string $carrier, int $id)
    {
        $model = $this->carrier($carrier, $id);
        $blocks = $model->blocks()->orderBy('order')->get();

        $cards = [];
        $unknown = [];
        foreach ($blocks as $block) {
            if (! $this->registry->has($block->type)) {
                $unknown[] = ['id' => $block->id, 'type' => $block->type];
                continue;
            }
            $definition = $this->registry->get($block->type);
            $cards[] = [
                'id' => $block->id,
                'type' => $block->type,
                'title' => $definition->title(),
                'is_active' => (bool) $block->is_active,
                'data' => $this->sync->toForm($definition->fields(), (array) ($block->data ?? [])),
                'readonly' => (int) ($block->data['_v'] ?? 1) > $definition->dataVersion(),
            ];
        }

        $types = [];
        foreach ($this->registry->all() as $key => $definition) {
            $types[$key] = [
                'key' => $key,
                'title' => $definition->title(),
                'description' => $definition->description(),
                'fields' => $definition->fields(),
                'slots' => $definition->photoSlots(),
                'defaults' => $this->sync->toForm($definition->fields(), []),
            ];
        }

        return view('blokforge::admin.editor', [
            'carrier' => $carrier,
            'carrierLabel' => config("constructor.carrier_labels.{$carrier}", $carrier),
            'model' => $model,
            'cards' => $cards,
            'unknown' => $unknown,
            'types' => $types,
            'forms' => $this->forms->options(),
            'previewWidth' => (int) config('constructor.preview.width', 1200),
            'packageVersion' => '1.0.0',
        ]);
    }

    public function update(Request $request, string $carrier, int $id)
    {
        $model = $this->carrier($carrier, $id);
        $payload = (array) $request->input('blocks', []);

        // Preview tokens (cbpv.invalid) are a preview-only mechanism and
        // must never reach stored data.
        if (str_contains((string) json_encode($payload), 'cbpv.invalid')) {
            abort(422, 'Preview photo tokens cannot be saved; upload the photo first.');
        }
        $keptIds = [];

        DB::transaction(function () use ($model, $payload, &$keptIds) {
            foreach ($payload as $order => $item) {
                $type = (string) ($item['type'] ?? '');
                if (! $this->registry->has($type)) {
                    continue; // unknown type in payload: ignore, never invent data
                }
                $definition = $this->registry->get($type);
                $data = $this->sync->fromForm($definition->fields(), (array) ($item['data'] ?? []));
                $data['_v'] = $definition->dataVersion();

                $block = ! empty($item['id'])
                    ? $model->blocks()->whereKey($item['id'])->first()
                    : null;

                if ($block && (int) ($block->data['_v'] ?? 1) > $definition->dataVersion()) {
                    $keptIds[] = $block->id; // newer data: preserve untouched
                    continue;
                }

                $block ??= $model->blocks()->make(['type' => $type]);
                $block->fill([
                    'type' => $type,
                    'order' => $order,
                    'data' => $data,
                    'is_active' => filter_var($item['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                ]);
                $block->save();
                $keptIds[] = $block->id;
            }

            // Delete only blocks of KNOWN types that were removed in the editor.
            // Unknown-type blocks are outside the registry and stay untouched.
            $model->blocks()
                ->whereIn('type', array_keys($this->registry->all()))
                ->whereNotIn('id', $keptIds)
                ->delete();
        });

        BlocksSynced::dispatch($model, $carrier);

        return response()->json(['ok' => true]);
    }

    private function carrier(string $carrier, int $id): Model
    {
        $class = config("constructor.carriers.{$carrier}");
        abort_unless($class && class_exists($class), 404, "Unknown carrier: {$carrier}");

        return $class::query()->findOrFail($id);
    }
}
