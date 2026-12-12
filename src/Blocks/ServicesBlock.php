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
        return 'Заголовок секции; у каждой услуги — фон, название, фотография.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Услуги', 'fields' => [['name' => 'bg_color', 'type' => 'color_alpha', 'label' => 'Фон карточки'], ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Название'], ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фотография']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 300, 'height' => 211, 'fit' => 'contain', 'hint' => 'Минимум 600×422']];
    }
}
