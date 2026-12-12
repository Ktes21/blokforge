<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class LogosBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'logos';
    }

    public function title(): string
    {
        return 'Логотипы';
    }

    public function description(): string
    {
        return 'Ряд логотипов брендов/партнёров.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Логотипы', 'fields' => [['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Логотип'], ['name' => 'alt', 'type' => 'text', 'label' => 'Название'], ['name' => 'link', 'type' => 'link', 'label' => 'Ссылка']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 220, 'height' => 50, 'fit' => 'contain', 'hint' => 'Минимум 440×100']];
    }
}
