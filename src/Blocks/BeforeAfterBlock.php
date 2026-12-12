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
        return 'Два фото с подписями «До» и «После».';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'before', 'type' => 'image', 'label' => 'Фото «До»'],
            ['name' => 'after', 'type' => 'image', 'label' => 'Фото «После»'],
            ['name' => 'before_label', 'type' => 'text', 'label' => 'Подпись «До»', 'default' => 'До'],
            ['name' => 'after_label', 'type' => 'text', 'label' => 'Подпись «После»', 'default' => 'После']
        ];
    }

    public function photoSlots(): array
    {
        return ['before' => ['width' => 690, 'height' => 450, 'fit' => 'cover', 'hint' => 'Минимум 1380×900'], 'after' => ['width' => 690, 'height' => 450, 'fit' => 'cover', 'hint' => 'Минимум 1380×900']];
    }
}
