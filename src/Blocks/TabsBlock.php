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
        return 'Вкладки: у каждой свой заголовок, текст, фото и кнопка.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Вкладки', 'fields' => [['name' => 'label', 'type' => 'text', 'label' => 'Подпись вкладки'], ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст'], ['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ButtonAction::field()]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
