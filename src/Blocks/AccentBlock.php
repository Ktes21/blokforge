<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class AccentBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'accent';
    }

    public function title(): string
    {
        return 'Акцент / цитата';
    }

    public function description(): string
    {
        return 'Крупный акцентный текст (цитата) с автором.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст цитаты', 'rules' => ['nullable', 'string']],
            ['name' => 'author', 'type' => 'text', 'label' => 'Автор', 'rules' => ['nullable', 'string', 'max:255']]
        ];
    }
}
