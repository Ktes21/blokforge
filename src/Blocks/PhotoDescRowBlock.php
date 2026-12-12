<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class PhotoDescRowBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'photo_desc_row';
    }

    public function title(): string
    {
        return 'Фото с описаниями';
    }

    public function description(): string
    {
        return 'Ряд карточек: фото, заголовок, описание.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Карточки', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 450, 'height' => 250, 'fit' => 'cover', 'hint' => 'Минимум 900×500']];
    }
}
