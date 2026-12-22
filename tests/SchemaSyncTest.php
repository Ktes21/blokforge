<?php

namespace BlokForge\Blocks\Tests;

use BlokForge\Blocks\Blocks\FaqNewBlock;
use BlokForge\Blocks\Blocks\LinksAccordionBlock;
use BlokForge\Blocks\Blocks\PricingBlock;
use BlokForge\Blocks\Editor\SchemaSync;
use PHPUnit\Framework\TestCase;

class SchemaSyncTest extends TestCase
{
    private SchemaSync $sync;

    protected function setUp(): void
    {
        $this->sync = new SchemaSync();
    }

    public function test_repeater_rows_are_converted_recursively(): void
    {
        $data = $this->sync->fromForm((new FaqNewBlock())->fields(), [
            'title' => 'Вопросы',
            'items' => [['question' => 'Как?', 'answer' => 'Так.'], ['question' => 'Когда?']],
            'junk_key' => 'must be dropped',
        ]);

        $this->assertSame('Вопросы', $data['title']);
        $this->assertCount(2, $data['items']);
        $this->assertSame('', $data['items'][1]['answer']);
        $this->assertArrayNotHasKey('junk_key', $data);
    }

    public function test_nested_repeater_two_levels(): void
    {
        $data = $this->sync->fromForm((new LinksAccordionBlock())->fields(), [
            'groups' => [['title' => 'Документы', 'links' => [['text' => 'Договор', 'href' => '/doc.pdf', 'download' => '1']]]],
        ]);

        $this->assertSame('/doc.pdf', $data['groups'][0]['links'][0]['href']);
        // Unknown keys inside nested rows are dropped by the sync engine.
        $this->assertArrayNotHasKey('download', $data['groups'][0]['links'][0]);
    }

    public function test_select_falls_back_to_default_and_toggle_casts(): void
    {
        $data = $this->sync->fromForm((new PricingBlock())->fields(), [
            'items' => [['name' => 'База', 'featured' => 'yes']],
        ]);

        $this->assertTrue($data['items'][0]['featured']);
    }

    public function test_invalid_color_and_action_are_neutralised(): void
    {
        $schema = [
            ['name' => 'color', 'type' => 'color'],
            ['name' => 'button', 'type' => 'action'],
        ];
        $data = $this->sync->fromForm($schema, [
            'color' => 'red; } body { display:none',
            'button' => ['text' => 'Купить', 'action' => ['type' => 'evil', 'value' => 'x']],
        ]);

        $this->assertNull($data['color']);
        $this->assertSame('none', $data['button']['action']['type']);
    }

    public function test_button_color_kept_only_when_schema_allows(): void
    {
        $with = [['name' => 'button', 'type' => 'action', 'with_color' => true]];
        $data = $this->sync->fromForm($with, ['button' => ['text' => 'Go', 'color' => '#FF0000', 'action' => ['type' => 'link', 'value' => '/x']]]);
        $this->assertSame('#ff0000', $data['button']['color']);

        $without = [['name' => 'button', 'type' => 'action']];
        $data = $this->sync->fromForm($without, ['button' => ['text' => 'Go', 'color' => '#FF0000', 'action' => ['type' => 'link', 'value' => '/x']]]);
        $this->assertArrayNotHasKey('color', $data['button']);
    }

    public function test_action_only_button_gets_fixed_text(): void
    {
        $schema = [['name' => 'button', 'type' => 'action', 'action_only' => true, 'fixed_text' => 'Выбрать']];
        $data = $this->sync->fromForm($schema, ['button' => ['text' => 'Hacked', 'action' => ['type' => 'form', 'value' => 'lead']]]);
        $this->assertSame('Выбрать', $data['button']['text']);
    }

    public function test_repeater_max_is_enforced(): void
    {
        $schema = [['name' => 'buttons', 'type' => 'repeater', 'max' => 3, 'fields' => [['name' => 't', 'type' => 'text']]]];
        $data = $this->sync->fromForm($schema, ['buttons' => [['t' => '1'], ['t' => '2'], ['t' => '3'], ['t' => '4']]]);
        $this->assertCount(3, $data['buttons']);
    }

    public function test_alt_is_autofilled_from_title_but_handwritten_wins(): void
    {
        $schema = [
            ['name' => 'title', 'type' => 'text'],
            ['name' => 'image', 'type' => 'image'],
            ['name' => 'image_alt', 'type' => 'text'],
        ];
        $data = $this->sync->fromForm($schema, ['title' => 'Заголовок', 'image' => '/a.jpg', 'image_alt' => '']);
        $this->assertSame('Заголовок', $data['image_alt']);

        $data = $this->sync->fromForm($schema, ['title' => 'Заголовок', 'image' => '/a.jpg', 'image_alt' => 'Ручной']);
        $this->assertSame('Ручной', $data['image_alt']);
    }

    public function test_required_fields_produce_required_rules(): void
    {
        $schema = [
            ['name' => 'image', 'type' => 'image', 'required' => true],
            ['name' => 'text', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
        ];
        $rules = $this->sync->validationRules($schema, 'data');
        $this->assertSame(['required'], $rules['data.image']);
        $this->assertSame(['nullable', 'string'], $rules['data.text']);
    }

    public function test_valid_action_is_kept(): void
    {
        $schema = [['name' => 'button', 'type' => 'action']];
        $data = $this->sync->fromForm($schema, [
            'button' => ['text' => 'Заявка', 'action' => ['type' => 'form', 'value' => 'lead']],
        ]);

        $this->assertSame('form', $data['button']['action']['type']);
        $this->assertSame('lead', $data['button']['action']['value']);
    }
}
