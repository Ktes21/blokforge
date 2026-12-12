<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class LinksAccordionBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'links_accordion';
    }

    public function title(): string
    {
        return 'Аккордеон ссылок';
    }

    public function description(): string
    {
        return 'Заголовок секции; разделы, в каждом — ссылки (название + адрес); разделы добавляются.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'groups', 'type' => 'repeater', 'label' => 'Разделы', 'fields' => [['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Название раздела'], ['name' => 'links', 'type' => 'repeater', 'label' => 'Ссылки', 'fields' => [['name' => 'text', 'required' => true, 'type' => 'text', 'label' => 'Название'], ['name' => 'href', 'required' => true, 'type' => 'link', 'label' => 'Ссылка']]]]]
        ];
    }
}
