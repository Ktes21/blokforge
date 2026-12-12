<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class PhotoTextBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'photo_text';
    }

    public function title(): string
    {
        return 'Фото и текст';
    }

    public function description(): string
    {
        return 'Фото, заголовок, описание, кнопка (без своего цвета).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
