<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TwoPhotosBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'two_photos';
    }

    public function title(): string
    {
        return 'Два фото';
    }

    public function description(): string
    {
        return 'Два фото рядом с подписями.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Фото', 'fields' => [['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'], ['name' => 'caption', 'type' => 'text', 'label' => 'Подпись']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 690, 'height' => 373, 'fit' => 'cover', 'hint' => 'Минимум 1380×746']];
    }
}
