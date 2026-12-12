<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TabsBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'tabs';
    }

    public function title(): string
    {
        return 'Вкладки';
    }

    public function description(): string
    {
        return 'Активный и неактивный цвета; у каждой вкладки — заголовок, описание, фото.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'color_active', 'type' => 'color', 'label' => 'Цвет активной вкладки'],
            ['name' => 'color_inactive', 'type' => 'color', 'label' => 'Цвет неактивной вкладки'],
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Вкладки', 'fields' => [['name' => 'label', 'required' => true, 'type' => 'text', 'label' => 'Подпись вкладки'], ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание'], ['name' => 'image', 'type' => 'image', 'label' => 'Фото']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
