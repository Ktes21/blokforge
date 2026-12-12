<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

/**
 * Merged block (2026-12 decision): the former contacts_map and
 * contacts_photo are one block — a repeatable contact list on the left,
 * and on the right either a photo or a map, chosen in the editor.
 */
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
        return 'Список контактов слева; справа — фото или карта на выбор.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Название', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subtitle', 'type' => 'text', 'label' => 'Подзаголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Контакты', 'fields' => [
                ['name' => 'label', 'type' => 'text', 'label' => 'Подпись'],
                ['name' => 'value', 'type' => 'text', 'label' => 'Значение'],
            ]],
            ['name' => 'side_type', 'type' => 'select', 'label' => 'Справа', 'options' => ['photo' => 'Фото', 'map' => 'Карта'], 'default' => 'photo'],
            ['name' => 'image', 'type' => 'image', 'label' => 'Фото (если выбрано фото)'],
            ['name' => 'map_embed', 'type' => 'textarea', 'label' => 'Код карты (если выбрана карта)'],
            ButtonAction::field(),
        ];
    }

    public function photoSlots(): array
    {
        return [
            'image' => ['width' => 690, 'height' => 373, 'fit' => 'cover', 'hint' => 'Минимум 1380×746'],
        ];
    }
}
