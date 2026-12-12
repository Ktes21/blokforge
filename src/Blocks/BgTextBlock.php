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
        return 'Фоновое фото, затемнение с прозрачностью, заголовок, подзаголовок, текст.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фоновое фото'],
            ['name' => 'overlay', 'type' => 'select', 'label' => 'Прозрачность тёмного наложения', 'options' => ['0' => 'Нет', '30' => '30%', '50' => '50%', '70' => '70%'], 'default' => '50'],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subtitle', 'type' => 'text', 'label' => 'Подзаголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1400, 'height' => 533, 'fit' => 'cover', 'hint' => 'Минимум 2800×1066']];
    }
}
