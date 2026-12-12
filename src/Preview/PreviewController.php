<?php

namespace BlokForge\Blocks\Preview;

use BlokForge\Blocks\Editor\SchemaSync;
use BlokForge\Blocks\Registry\BlockRegistry;
use BlokForge\Blocks\Rendering\BlockRenderer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Server-side preview of one block from UNSAVED form data.
 *
 * Pipeline (same as save, so the preview cannot lie):
 *   form values -> SchemaSync (defaults, validation of colors/actions)
 *   -> fresh-photo substitution -> front template of the project's theme.
 *
 * Fresh photos: before a block is saved, an uploaded photo has no URL
 * yet. The editor sends it as a data URL and puts a token in the field:
 *   https://cbpv.invalid/__CBPV_1__
 * Tokens are replaced recursively in the data before rendering; stored
 * data never contains tokens (save rejects the cbpv.invalid host).
 */
class PreviewController extends Controller
{
    public const TOKEN_HOST = 'https://cbpv.invalid/';

    public function __construct(
        private BlockRegistry $registry,
        private SchemaSync $sync,
        private BlockRenderer $renderer,
    ) {}

    public function show(Request $request)
    {
        $type = (string) $request->input('type');
        abort_unless($this->registry->has($type), 422, "Unknown block type: {$type}");

        $definition = $this->registry->get($type);
        $data = $this->sync->fromForm($definition->fields(), (array) $request->input('data', []));
        $data = $this->substitutePhotos($data, (array) $request->input('photos', []));

        return response()->json([
            'html' => $this->renderer->render($type, $data),
            'width' => (int) config('constructor.preview.width', 1200),
        ]);
    }

    private function substitutePhotos(mixed $value, array $photos): mixed
    {
        if (is_array($value)) {
            return array_map(fn ($v) => $this->substitutePhotos($v, $photos), $value);
        }
        if (is_string($value) && str_starts_with($value, self::TOKEN_HOST)) {
            $token = substr($value, strlen(self::TOKEN_HOST));
            return $photos[$token] ?? '';
        }
        return $value;
    }
}
