<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class FaqNewBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'faq_new';
    }

    public function title(): string
    {
        return 'Вопросы и ответы';
    }

    public function description(): string
    {
        return 'Аккордеон вопрос/ответ.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Вопросы', 'fields' => [['name' => 'question', 'required' => true, 'type' => 'text', 'label' => 'Вопрос'], ['name' => 'answer', 'required' => true, 'type' => 'textarea', 'label' => 'Ответ']]]
        ];
    }
}
