<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class ReviewsBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'reviews';
    }

    public function title(): string
    {
        return 'Отзывы';
    }

    public function description(): string
    {
        return 'Отзывы клиентов с оценкой и фото.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Отзывы', 'fields' => [['name' => 'author', 'required' => true, 'type' => 'text', 'label' => 'Автор'], ['name' => 'rating', 'type' => 'select', 'label' => 'Оценка', 'options' => ['5' => '5', '4' => '4', '3' => '3', '2' => '2', '1' => '1'], 'default' => '5'], ['name' => 'text', 'required' => true, 'type' => 'textarea', 'label' => 'Текст отзыва'], ['name' => 'photo', 'type' => 'image', 'label' => 'Фото автора'], ['name' => 'date', 'type' => 'text', 'label' => 'Дата']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.photo' => ['width' => 100, 'height' => 100, 'fit' => 'cover', 'hint' => 'Минимум 200×200']];
    }
}
