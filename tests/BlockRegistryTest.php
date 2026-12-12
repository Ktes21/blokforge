<?php

namespace BlokForge\Blocks\Tests;

use BlokForge\Blocks\Blocks\IntroBlock;
use BlokForge\Blocks\Forms\FormsRegistry;
use BlokForge\Blocks\Registry\BlockRegistry;
use PHPUnit\Framework\TestCase;

class BlockRegistryTest extends TestCase
{
    public function test_registry_registers_definition_by_key(): void
    {
        $registry = new BlockRegistry();
        $registry->register(IntroBlock::class);

        $this->assertTrue($registry->has('intro'));
        $this->assertSame(1, $registry->get('intro')->dataVersion());
    }

    public function test_forms_registry_options_for_editor_selects(): void
    {
        $forms = new FormsRegistry();
        $forms->register('lead', ['title' => 'Заявка']);

        $this->assertSame(['lead' => 'Заявка'], $forms->options());
    }
}
