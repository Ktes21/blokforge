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
        return 'Заголовок и описание по центру (или слева).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'align', 'type' => 'select', 'label' => 'Выравнивание', 'options' => ['center' => 'По центру', 'left' => 'Слева'], 'default' => 'center']
        ];
    }
}
