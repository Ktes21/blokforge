<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class IntroBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'intro';
    }

    public function title(): string
    {
        return 'Ознакомительный блок';
    }

    public function description(): string
    {
        return 'Заголовок, текст, фото справа и кнопка.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото', 'rules' => ['nullable', 'string']],
            ButtonAction::field(),
        ];
    }

    public function photoSlots(): array
    {
        return [
            'image' => ['width' => 700, 'height' => 300, 'fit' => 'cover', 'hint' => 'Минимум 1400×600'],
        ];
    }
}
