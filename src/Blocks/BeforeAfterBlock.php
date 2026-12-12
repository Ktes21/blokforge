<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class BeforeAfterBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'before_after';
    }

    public function title(): string
    {
        return 'До / После';
    }

    public function description(): string
    {
        return 'Заголовок секции; фото «До» с описанием и фото «После» с описанием.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'before', 'required' => true, 'type' => 'image', 'label' => 'Фото «До»'],
            ['name' => 'before_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'before_text', 'type' => 'textarea', 'label' => 'Описание «До»', 'rules' => ['nullable', 'string']],
            ['name' => 'after', 'required' => true, 'type' => 'image', 'label' => 'Фото «После»'],
            ['name' => 'after_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'after_text', 'type' => 'textarea', 'label' => 'Описание «После»', 'rules' => ['nullable', 'string']]
        ];
    }

    public function photoSlots(): array
    {
        return ['before' => ['width' => 690, 'height' => 450, 'fit' => 'cover', 'hint' => 'Минимум 1380×900'], 'after' => ['width' => 690, 'height' => 450, 'fit' => 'cover', 'hint' => 'Минимум 1380×900']];
    }
}
