<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TilesBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'tiles';
    }

    public function title(): string
    {
        return 'Плитки';
    }

    public function description(): string
    {
        return 'Фон секции с прозрачностью, заголовок и описание секции, плитки; нумерация — автоматическая, включается переключателем.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'bg_color', 'type' => 'color_alpha', 'label' => 'Цвет фона секции'],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'description', 'type' => 'textarea', 'label' => 'Описание секции', 'rules' => ['nullable', 'string']],
            ['name' => 'show_numbers', 'type' => 'toggle', 'label' => 'Показывать нумерацию плиток', 'default' => false],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Плитки', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 630, 'height' => 176, 'fit' => 'cover', 'hint' => 'Минимум 1260×352']];
    }
}
