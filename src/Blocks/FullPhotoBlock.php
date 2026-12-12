<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class FullPhotoBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'full_photo';
    }

    public function title(): string
    {
        return 'Фото на всю ширину';
    }

    public function description(): string
    {
        return 'Одно фото на всю ширину экрана с подписью.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'caption', 'type' => 'text', 'label' => 'Подпись', 'rules' => ['nullable', 'string', 'max:255']]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1600, 'height' => 500, 'fit' => 'cover', 'hint' => 'Минимум 3200×1000']];
    }
}
