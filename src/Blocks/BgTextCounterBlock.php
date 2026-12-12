<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class BgTextCounterBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'bg_text_counter';
    }

    public function title(): string
    {
        return 'Текст с фоном и счётчики';
    }

    public function description(): string
    {
        return 'Как «Текст с фоном» + счётчики (число и подпись). Жёсткого лимита нет, оптимально до 6 — плашка макета рассчитана на 6.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фоновое фото'],
            ['name' => 'overlay', 'type' => 'select', 'label' => 'Прозрачность тёмного наложения', 'options' => ['0' => 'Нет', '30' => '30%', '50' => '50%', '70' => '70%'], 'default' => '50'],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subtitle', 'type' => 'text', 'label' => 'Подзаголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Счётчики (оптимально до 6)', 'fields' => [['name' => 'value', 'required' => true, 'type' => 'text', 'label' => 'Число'], ['name' => 'caption', 'required' => true, 'type' => 'text', 'label' => 'Подпись']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1400, 'height' => 533, 'fit' => 'cover', 'hint' => 'Минимум 2800×1066']];
    }
}
