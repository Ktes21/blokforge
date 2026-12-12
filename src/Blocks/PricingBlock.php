<?php

namespace BlokForge\Blocks\Blocks;

use BlokForge\Blocks\Actions\ButtonAction;

class PricingBlock extends BlockDefinition
{
    public function key(): string
    {
        return 'pricing';
    }

    public function title(): string
    {
        return 'Цены / тарифы';
    }

    public function description(): string
    {
        return 'Карточки тарифов с ценой и кнопкой.';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Тарифы', 'fields' => [['name' => 'name', 'type' => 'text', 'label' => 'Название'], ['name' => 'price', 'type' => 'text', 'label' => 'Цена'], ['name' => 'period', 'type' => 'text', 'label' => 'Период'], ['name' => 'features', 'type' => 'textarea', 'label' => 'Возможности (по одной в строке)'], ['name' => 'featured', 'type' => 'toggle', 'label' => 'Выделить тариф', 'default' => false], ButtonAction::field()]]
        ];
    }
}
