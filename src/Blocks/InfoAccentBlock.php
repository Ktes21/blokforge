<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class InfoAccentBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'info_accent';
    }

    public function title(): string
    {
        return 'Инфо-акцент';
    }

    public function description(): string
    {
        return 'Фон — цветом или градиентом (выбор в редакторе); фото, заголовок, акцентный текст со ссылкой, описание.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'bg_mode', 'type' => 'select', 'label' => 'Фон', 'options' => ['gradient' => 'Градиент', 'color' => 'Цвет'], 'default' => 'gradient'],
            ['name' => 'bg_color', 'type' => 'color', 'label' => 'Цвет / начало градиента', 'default' => '#295eff'],
            ['name' => 'bg_color2', 'type' => 'color', 'label' => 'Конец градиента', 'default' => '#7aa2ff'],
            ['name' => 'image', 'required' => true, 'type' => 'image', 'label' => 'Фото'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'accent_text', 'type' => 'text', 'label' => 'Акцентный текст', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'accent_link', 'type' => 'link', 'label' => 'Ссылка акцентного текста'],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']]
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 572, 'height' => 308, 'fit' => 'cover', 'hint' => 'Минимум 1144×616']];
    }
}
