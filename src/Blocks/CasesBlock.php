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
        return 'Кейсы / работы';
    }

    public function description(): string
    {
        return 'Заголовок секции; у каждого кейса — фото, название, ссылка.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Кейсы', 'fields' => [['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'], ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Название'], ['name' => 'link', 'type' => 'link', 'label' => 'Ссылка']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 450, 'height' => 300, 'fit' => 'cover', 'hint' => 'Минимум 900×600']];
    }
}
