<?php

namespace BlokForge\Blocks\Editor;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Block editor: list of block cards (content + live preview), add modal,
 * drag order, duplicate, enable/disable, collapse. Behaviour lives only
 * in the package; projects cannot override the editor.
 *
 * TODO (stage 1): carrier resolution, schema-driven sync, save events.
 */
class EditorController extends Controller
{
    public function edit(string $carrier, int $id)
    {
        return view('blokforge::admin.editor', compact('carrier', 'id'));
    }

    public function update(Request $request, string $carrier, int $id)
    {
        // Schema-driven sync replaces the legacy per-type parsing chain:
        // each block definition's field schema drives form -> data and back.
        abort(501, 'Stage 1: sync not implemented yet.');
    }
}
