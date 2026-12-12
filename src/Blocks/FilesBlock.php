<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class FilesBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'files';
    }

    public function title(): string
    {
        return 'Файлы';
    }

    public function description(): string
    {
        return 'Список файлов для скачивания.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Файлы', 'fields' => [['name' => 'title', 'type' => 'text', 'label' => 'Название'], ['name' => 'url', 'type' => 'link', 'label' => 'Ссылка на файл'], ['name' => 'meta', 'type' => 'text', 'label' => 'Формат и размер']]]
        ];
    }
}
