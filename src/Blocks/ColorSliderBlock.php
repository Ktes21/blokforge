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
        return 'Свотчи цветов переключают фото. Проектно-специфичен (авто), оставлен в базе до отдельного решения.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Цвета', 'fields' => [['name' => 'name', 'type' => 'text', 'label' => 'Название цвета'], ['name' => 'color', 'type' => 'color', 'label' => 'Цвет свотча'], ['name' => 'image', 'type' => 'image', 'label' => 'Фото']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1133, 'height' => 350, 'fit' => 'contain', 'hint' => 'Минимум 2266×700']];
    }
}
