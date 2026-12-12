<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class CasesBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'cases';
    }

    public function title(): string
    {
        return 'Кейсы';
    }

    public function description(): string
    {
        return 'Карточки кейсов/работ со ссылкой.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Кейсы', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок'], ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание'], ['name' => 'link', 'type' => 'link', 'label' => 'Ссылка на кейс']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 450, 'height' => 300, 'fit' => 'cover', 'hint' => 'Минимум 900×600']];
    }
}
