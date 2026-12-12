<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class AccentBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'accent';
    }

    public function title(): string
    {
        return 'Акцентный блок';
    }

    public function description(): string
    {
        return 'Цвет, заголовок, описание.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'color', 'type' => 'color_alpha', 'label' => 'Цвет'],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']]
        ];
    }
}
