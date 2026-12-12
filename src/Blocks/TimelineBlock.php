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
        return 'Таймлайн';
    }

    public function description(): string
    {
        return 'События по датам: история, этапы.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'События', 'fields' => [['name' => 'date', 'type' => 'text', 'label' => 'Дата/год'], ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание']]]
        ];
    }
}
