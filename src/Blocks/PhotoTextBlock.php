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
        return 'Большое фото и текст рядом; сторона фото — переключателем.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'reverse', 'type' => 'toggle', 'label' => 'Фото справа', 'default' => false],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
