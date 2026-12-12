<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TimelineBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'timeline';
    }

    public function title(): string
    {
        return 'История / этапы';
    }

    public function description(): string
    {
        return 'Заголовок секции; точки: заголовок/дата и описание, добавляются по одной.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Точки', 'fields' => [['name' => 'date', 'required' => true, 'type' => 'text', 'label' => 'Заголовок / дата'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание']]]
        ];
    }
}
