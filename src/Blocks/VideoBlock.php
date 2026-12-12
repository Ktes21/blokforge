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
        return 'Видео (YouTube/Vimeo) с постером.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'video_url', 'type' => 'link', 'label' => 'Ссылка на видео', 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => 'poster', 'type' => 'image', 'label' => 'Постер']
        ];
    }

    public function photoSlots(): array
    {
        return ['poster' => ['width' => 1280, 'height' => 720, 'fit' => 'cover', 'hint' => 'Минимум 2560×1440']];
    }
}
