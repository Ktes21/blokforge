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
        return 'Встроенная карта на всю ширину.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'embed', 'type' => 'textarea', 'label' => 'Код карты (embed)', 'rules' => ['nullable', 'string']]
        ];
    }
}
