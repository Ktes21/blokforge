<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class StepsNewBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'steps_new';
    }

    public function title(): string
    {
        return 'Шаги';
    }

    public function description(): string
    {
        return 'Заголовок секции; шаги (заголовок + описание); финальный шаг — заголовок и цвет.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Шаги', 'fields' => [['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок шага'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание']]],
            ['name' => 'final_title', 'type' => 'text', 'label' => 'Финальный шаг: заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'final_color', 'type' => 'color', 'label' => 'Финальный шаг: цвет']
        ];
    }
}
