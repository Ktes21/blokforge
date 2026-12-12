<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class CtaFormBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'cta_form';
    }

    public function title(): string
    {
        return 'Призыв с формой';
    }

    public function description(): string
    {
        return 'Заголовок, текст и форма из реестра форм пакета.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'form', 'type' => 'form_ref', 'label' => 'Форма', 'default' => 'lead'],
            ['name' => 'button_text', 'type' => 'text', 'label' => 'Текст кнопки', 'default' => 'Отправить']
        ];
    }
}
