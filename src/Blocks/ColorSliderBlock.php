<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class ColorSliderBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'color_slider';
    }

    public function title(): string
    {
        return 'Слайдер цветов';
    }

    public function description(): string
    {
        return 'Переключатель «цветные плитки»: выключено — только фото; включено — фото + название + цвет у каждого слайда.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'show_colors', 'type' => 'toggle', 'label' => 'Показывать цветные плитки', 'default' => true],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Слайды', 'fields' => [['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'], ['name' => 'name', 'type' => 'text', 'label' => 'Название'], ['name' => 'color', 'type' => 'color', 'label' => 'Цвет плитки']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1133, 'height' => 350, 'fit' => 'contain', 'hint' => 'Минимум 2266×700']];
    }
}
