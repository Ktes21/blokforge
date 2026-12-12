<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class MapBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'map';
    }

    public function title(): string
    {
        return 'Карта';
    }

    public function description(): string
    {
        return 'Карта на всю ширину: вставляется iframe.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'embed', 'required' => true, 'type' => 'textarea', 'label' => 'Iframe карты', 'rules' => ['nullable', 'string']]
        ];
    }
}
