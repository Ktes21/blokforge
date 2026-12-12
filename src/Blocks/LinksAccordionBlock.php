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
        return 'Группы ссылок аккордеоном.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'groups', 'type' => 'repeater', 'label' => 'Группы', 'fields' => [['name' => 'title', 'type' => 'text', 'label' => 'Заголовок группы'], ['name' => 'links', 'type' => 'repeater', 'label' => 'Ссылки', 'fields' => [['name' => 'text', 'type' => 'text', 'label' => 'Текст'], ['name' => 'href', 'type' => 'link', 'label' => 'Ссылка'], ['name' => 'download', 'type' => 'toggle', 'label' => 'Скачивать', 'default' => false]]]]]
        ];
    }
}
