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
        return 'Инфо блок с фото';
    }

    public function description(): string
    {
        return 'Фото, заголовок, описание и метки-плитки (текст + фон каждой).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ['name' => 'tags', 'type' => 'repeater', 'label' => 'Метки (например «Важно», «Срочно»)', 'fields' => [['name' => 'text', 'required' => true, 'type' => 'text', 'label' => 'Текст метки'], ['name' => 'color', 'type' => 'color_alpha', 'label' => 'Фон метки']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 1155, 'height' => 534, 'fit' => 'cover', 'hint' => 'Минимум 2310×1068']];
    }
}
