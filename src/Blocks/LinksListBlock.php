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
        return 'Список ссылок/документов.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Ссылки', 'fields' => [['name' => 'text', 'type' => 'text', 'label' => 'Текст'], ['name' => 'href', 'type' => 'link', 'label' => 'Ссылка'], ['name' => 'download', 'type' => 'toggle', 'label' => 'Скачивать', 'default' => false]]]
        ];
    }
}
