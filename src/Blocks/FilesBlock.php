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
        return 'Документы и прайсы';
    }

    public function description(): string
    {
        return 'Заголовок секции; у каждого файла — название и загруженный документ; формат (PDF, DOC…) определяется автоматически по файлу.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Файлы', 'fields' => [['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Название'], ['name' => 'file', 'required' => true, 'type' => 'file', 'label' => 'Документ']]]
        ];
    }
}
