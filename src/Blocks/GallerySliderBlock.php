<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class GallerySliderBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'gallery_slider';
    }

    public function title(): string
    {
        return 'Галерея-слайдер';
    }

    public function description(): string
    {
        return 'Слайдер фотографий с подписями (универсальная замена ext_int_slider).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Слайды', 'fields' => [['name' => 'image', 'type' => 'image', 'label' => 'Фото'], ['name' => 'caption', 'type' => 'text', 'label' => 'Подпись']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1400, 'height' => 600, 'fit' => 'cover', 'hint' => 'Минимум 2800×1200']];
    }
}
