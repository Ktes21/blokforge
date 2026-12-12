<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TeamBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'team';
    }

    public function title(): string
    {
        return 'Наша команда';
    }

    public function description(): string
    {
        return 'Заголовок секции; у каждого сотрудника — фото, ФИО, должность и контакты (указываются по усмотрению).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Сотрудники', 'fields' => [['name' => 'photo', 'type' => 'image', 'label' => 'Фото'], ['name' => 'name', 'required' => true, 'type' => 'text', 'label' => 'ФИО'], ['name' => 'role', 'required' => true, 'type' => 'text', 'label' => 'Должность'], ['name' => 'contacts', 'type' => 'text', 'label' => 'Контакты']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.photo' => ['width' => 450, 'height' => 560, 'fit' => 'cover', 'hint' => 'Минимум 900×1120']];
    }
}
