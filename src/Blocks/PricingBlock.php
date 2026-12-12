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
        return 'Заголовок секции и акцентный цвет на всю секцию; тариф: заголовок, цена, описание, список, кнопка «Выбрать» (указывается только, куда ведёт) и переключатель «сделать акцентом».';
    }

    public function fields(): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'accent_color', 'type' => 'color', 'label' => 'Акцентный цвет секции'],
            ['name' => 'items', 'type' => 'repeater', 'label' => 'Тарифы', 'fields' => [['name' => 'name', 'required' => true, 'type' => 'text', 'label' => 'Заголовок тарифа'], ['name' => 'price', 'required' => true, 'type' => 'text', 'label' => 'Цена'], ['name' => 'description', 'type' => 'textarea', 'label' => 'Описание'], ['name' => 'features', 'type' => 'textarea', 'label' => 'Список (по одному пункту в строке)'], ButtonAction::field('button', actionOnly: true, fixedText: 'Выбрать'), ['name' => 'featured', 'type' => 'toggle', 'label' => 'Сделать акцентом (фон — акцентный цвет секции)', 'default' => false]]]
        ];
    }
}
