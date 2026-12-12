<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class VideoBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'video';
    }

    public function title(): string
    {
        return 'Видео';
    }

    public function description(): string
    {
        return 'Заголовок секции и ссылка на видео (плеер).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'video_url', 'required' => true, 'type' => 'link', 'label' => 'Ссылка на видео', 'rules' => ['nullable', 'string', 'max:500']]
        ];
    }
}
