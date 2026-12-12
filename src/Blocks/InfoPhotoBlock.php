<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class InfoPhotoBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'info_photo';
    }

    public function title(): string
    {
        return 'Инфо с фото';
    }

    public function description(): string
    {
        return 'Текст и большое фото.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'body', 'type' => 'wysiwyg', 'label' => 'Текст', 'rules' => ['nullable', 'string']],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото'],
            ButtonAction::field()
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
