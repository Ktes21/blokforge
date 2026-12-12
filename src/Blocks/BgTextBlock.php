<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class BgTextBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'bg_text';
    }

    public function title(): string
    {
        return 'Текст с фоном';
    }

    public function description(): string
    {
        return 'Заголовок и текст поверх фонового фото на всю ширину.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subtitle', 'type' => 'text', 'label' => 'Подзаголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фоновое фото'],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1400, 'height' => 533, 'fit' => 'cover', 'hint' => 'Минимум 2800×1066']];
    }
}
