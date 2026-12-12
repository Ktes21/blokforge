<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class BgTextCounterBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'bg_text_counter';
    }

    public function title(): string
    {
        return 'Текст с фоном и счётчики';
    }

    public function description(): string
    {
        return 'Фон, заголовок и плашка счётчиков поверх.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фоновое фото'],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Счётчики', 'fields' => [['name' => 'value', 'type' => 'text', 'label' => 'Значение'], ['name' => 'caption', 'type' => 'text', 'label' => 'Подпись']]],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1400, 'height' => 533, 'fit' => 'cover', 'hint' => 'Минимум 2800×1066']];
    }
}
