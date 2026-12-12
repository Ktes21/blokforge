<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TitleDescBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'title_desc';
    }

    public function title(): string
    {
        return 'Заголовок с описанием';
    }

    public function description(): string
    {
        return 'Только заголовок и описание.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']]
        ];
    }
}
