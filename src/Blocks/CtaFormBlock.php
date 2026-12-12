<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class CtaFormBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'cta_form';
    }

    public function title(): string
    {
        return 'Форма (призыв)';
    }

    public function description(): string
    {
        return 'Фон-фото, заголовок, описание; какие поля показывать (имя, телефон, почта) — переключателями; галочка согласия — по умолчанию включена; отправка — в форму из реестра (куда отправлять).';
    }

    public function fields(): array
    {
        return [
            ['name' => 'bg_image', 'type' => 'image', 'label' => 'Фон (фото)'],
            ['name' => 'bg_image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'title', 'required' => true, 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ['name' => 'show_name', 'type' => 'toggle', 'label' => 'Поле «Имя»', 'default' => true],
            ['name' => 'show_phone', 'type' => 'toggle', 'label' => 'Поле «Телефон»', 'default' => true],
            ['name' => 'show_email', 'type' => 'toggle', 'label' => 'Поле «Почта»', 'default' => false],
            ['name' => 'consent', 'type' => 'toggle', 'label' => 'Галочка согласия', 'default' => true],
            ['name' => 'form', 'type' => 'form_ref', 'label' => 'Куда отправлять (форма из реестра)', 'default' => 'lead'],
            ['name' => 'button_text', 'type' => 'text', 'label' => 'Текст кнопки', 'default' => 'Отправить']
        ];
    }

    public function photoSlots(): array
    {
        return ['bg_image' => ['width' => 1400, 'height' => 500, 'fit' => 'cover', 'hint' => 'Минимум 2800×1000']];
    }
}
