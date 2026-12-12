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
        return 'Галерея';
    }

    public function description(): string
    {
        return 'Фото и необязательная ссылка у каждого фото. Не дублирует слайдер цветов: здесь нет цветов, только фото + ссылка.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Фото', 'fields' => [['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'], ['name' => 'link', 'type' => 'link', 'label' => 'Ссылка']]]
        ];
    }

    public function photoSlots(): array
    {
        return ['items.image' => ['width' => 1400, 'height' => 600, 'fit' => 'cover', 'hint' => 'Минимум 2800×1200']];
    }
}
