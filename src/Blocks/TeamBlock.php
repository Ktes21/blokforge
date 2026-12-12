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
        return 'Команда';
    }

    public function description(): string
    {
        return 'Карточки сотрудников: фото, имя, роль.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Сотрудники', 'fields' => [['name' => 'photo', 'type' => 'image', 'label' => 'Фото'], ['name' => 'name', 'type' => 'text', 'label' => 'Имя'], ['name' => 'role', 'type' => 'text', 'label' => 'Роль'], ['name' => 'text', 'type' => 'textarea', 'label' => 'О сотруднике']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.photo' => ['width' => 450, 'height' => 560, 'fit' => 'cover', 'hint' => 'Минимум 900×1120']];
    }
}
