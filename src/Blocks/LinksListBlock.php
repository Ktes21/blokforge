<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class LinksListBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'links_list';
    }

    public function title(): string
    {
        return 'Список ссылок';
    }

    public function description(): string
    {
        return 'Заголовок секции и ссылки (текст + адрес), добавляются по одной.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Ссылки', 'fields' => [['name' => 'text', 'required' => true, 'type' => 'text', 'label' => 'Текст ссылки'], ['name' => 'href', 'required' => true, 'type' => 'link', 'label' => 'Ссылка']]]
        ];
    }
}
