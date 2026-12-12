<?php

namespace BlokForge\Blocks\Blocks;

class TextBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'text';
    }

    public function title(): string
    {
        return 'Просто текст';
    }

    public function description(): string
    {
        return 'Текст на всю ширину: абзацы, подзаголовки, списки. Без карточки и центровки.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'body', 'required' => true, 'type' => 'wysiwyg', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
        ];
    }
}
