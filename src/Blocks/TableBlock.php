<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class TableBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'table';
    }

    public function title(): string
    {
        return 'Таблица';
    }

    public function description(): string
    {
        return 'Таблица: колонки и строки (ячейки строки — через « | »).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'columns', 'type' => 'repeater', 'label' => 'Колонки', 'fields' => [['name' => 'title', 'type' => 'text', 'label' => 'Заголовок колонки']]],
            ['name' => 'rows', 'type' => 'repeater', 'label' => 'Строки', 'fields' => [['name' => 'cells', 'required' => true, 'type' => 'text', 'label' => 'Ячейки через « | »']]]
        ];
    }
}
