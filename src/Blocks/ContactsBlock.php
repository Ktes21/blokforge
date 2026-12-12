<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class ContactsBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'contacts';
    }

    public function title(): string
    {
        return 'Контакты';
    }

    public function description(): string
    {
        return 'Заголовок, подзаголовок, описание; контакты — конструктором с иконками (адрес, телефон, почта, время работы — любой можно добавить несколько раз); соцсети; кнопка со своим цветом; справа — фото или карта.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subtitle', 'type' => 'text', 'label' => 'Подзаголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'text', 'type' => 'textarea', 'label' => 'Описание', 'rules' => ['nullable', 'string']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Контакты', 'fields' => [['name' => 'icon', 'type' => 'select', 'label' => 'Иконка', 'options' => ['address' => 'Адрес', 'phone' => 'Телефон', 'email' => 'Почта', 'clock' => 'Время работы', 'none' => 'Без иконки'], 'default' => 'none'], ['name' => 'label', 'type' => 'text', 'label' => 'Подпись'], ['name' => 'value', 'required' => true, 'type' => 'text', 'label' => 'Значение']]],
            ['name' => 'socials', 'type' => 'repeater', 'label' => 'Соцсети', 'fields' => [['name' => 'icon', 'type' => 'select', 'label' => 'Сеть', 'options' => ['telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'viber' => 'Viber', 'instagram' => 'Instagram', 'vk' => 'VK', 'youtube' => 'YouTube'], 'default' => 'telegram'], ['name' => 'link', 'required' => true, 'type' => 'link', 'label' => 'Ссылка']]],
            ButtonAction::field(withColor: true),
            ['name' => 'side_type', 'type' => 'select', 'label' => 'Справа', 'options' => ['photo' => 'Фото', 'map' => 'Карта'], 'default' => 'photo'],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото (если выбрано фото)'],
            ['name' => 'image_alt', 'type' => 'text', 'label' => 'Alt фото (необязательно — подставится из заголовка)', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'map_embed', 'type' => 'textarea', 'label' => 'Iframe карты (если выбрана карта)']
        ];
    }

    public function photoSlots(): array
    {
        return ['image' => ['width' => 690, 'height' => 373, 'fit' => 'cover', 'hint' => 'Минимум 1380×746']];
    }
}
