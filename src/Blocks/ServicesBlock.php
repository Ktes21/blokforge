<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class ServicesBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'services';
    }

    public function title(): string
    {
        return 'Услуги';
    }

    public function description(): string
    {
        return 'Карточки услуг с картинкой, ценой и кнопкой.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Услуги', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Картинка'], ['name' => 'title', 'type' => 'text', 'label' => 'Название'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание'], ['name' => 'price', 'type' => 'text', 'label' => 'Цена'], ButtonAction::field()]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 300, 'height' => 211, 'fit' => 'contain', 'hint' => 'Минимум 600×422']];
    }
}
