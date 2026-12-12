<?php

namespace BlokForge\Blocks\Demo;

use BlokForge\Blocks\Rendering\BlockRenderer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Demo stand "all blocks": renders every registered block type from
 * sample data in one page, with three switchable test themes. This is
 * the stage-1 acceptance surface: with any reasonable theme variables
 * no block may break its geometry.
 */
class DemoController extends Controller
{
    public function __construct(private BlockRenderer $renderer) {}

    public function index(Request $request)
    {
        $theme = (string) $request->query('theme', 'default');
        $blocks = [];
        foreach (DemoData::samples() as $key => $data) {
            $blocks[$key] = $this->renderer->render($key, $data);
        }

        return view('blokforge::demo.all', [
            'blocks' => $blocks,
            'theme' => $theme,
            'themes' => DemoData::themes(),
        ]);
    }
}
