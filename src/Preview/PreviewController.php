<?php

namespace BlokForge\Blocks\Preview;

use BlokForge\Blocks\Rendering\BlockRenderer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Server-side preview of one block from unsaved form data, rendered with
 * the same front template as the site (in the project's theme, so the
 * preview does not lie). Freshly uploaded photos are substituted as
 * data URLs before the block is saved.
 */
class PreviewController extends Controller
{
    public function __construct(private BlockRenderer $renderer) {}

    public function show(Request $request)
    {
        $html = $this->renderer->render(
            (string) $request->input('type'),
            (array) $request->input('data', []),
        );

        return response()->json(['html' => $html]);
    }
}
