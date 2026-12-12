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

        $this->assertTrue($data['groups'][0]['links'][0]['download']);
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
