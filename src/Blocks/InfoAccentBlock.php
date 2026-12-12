<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class InfoAccentBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'info_accent';
    }

    public function title(): string
    {
        return 'Инфо-акцент';
    }

    public function description(): string
    {
        return 'Текст с акцентной иллюстрацией.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Иллюстрация'],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 572, 'height' => 308, 'fit' => 'cover', 'hint' => 'Минимум 1144×616']];
    }
}
