<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class PromoBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'promo';
    }

    public function title(): string
    {
        return 'Промо';
    }

    public function description(): string
    {
        return 'Фон, два фото, заголовок, описание и до трёх кнопок (у каждой свой цвет, текст и действие).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'bg_color', 'type' => 'color_alpha', 'label' => 'Цвет фона'],
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото 1'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'image2', 'type' => 'image', 'label' => 'Фото 2'],
            ['name' => 'image2_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ['name' => 'buttons', 'type' => 'repeater', 'label' => 'Кнопки (до 3)', 'max' => 3, 'fields' => [ButtonAction::field('button', withColor: true)]]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 679, 'height' => 261, 'fit' => 'cover', 'hint' => 'Минимум 1358×522'], 'image2' => ['width' => 679, 'height' => 261, 'fit' => 'cover', 'hint' => 'Минимум 1358×522']];
    }
}
