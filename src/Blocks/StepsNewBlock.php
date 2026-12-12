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
        return 'Шаги по порядку с необязательным логотипом.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'logo', 'type' => 'image', 'label' => 'Логотип'],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Шаги', 'fields' => [['name' => 'text', 'type' => 'textarea', 'label' => 'Текст шага']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['logo' => ['width' => 100, 'height' => 34, 'fit' => 'contain', 'hint' => 'Минимум 200×68']];
    }
}
