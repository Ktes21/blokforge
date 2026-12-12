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
        return 'Заголовок, текст, кнопка и фото или коллаж из трёх фото.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'images', 'type' => 'repeater', 'label' => 'Коллаж (если задан — вместо одного фото)', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото']]],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 679, 'height' => 261, 'fit' => 'cover', 'hint' => 'Минимум 1358×522']];
    }
}
