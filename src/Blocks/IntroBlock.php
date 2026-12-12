<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class IntroBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'intro';
    }

    public function title(): string
    {
        return 'Ознакомительный блок';
    }

    public function description(): string
    {
        return 'Фон, картинка, заголовок, описание и кнопка со своим цветом.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'bg_color', 'type' => 'color_alpha', 'label' => 'Цвет фона'],
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Картинка'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ButtonAction::field(withColor: true)
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 700, 'height' => 300, 'fit' => 'cover', 'hint' => 'Минимум 1400×600']];
    }
}
