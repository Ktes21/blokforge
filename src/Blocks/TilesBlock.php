<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TilesBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'tiles';
    }

    public function title(): string
    {
        return 'Плитки';
    }

    public function description(): string
    {
        return 'Карточки-плитки: заголовок, текст, необязательное фото.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Плитки', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 630, 'height' => 176, 'fit' => 'cover', 'hint' => 'Минимум 1260×352']];
    }
}
