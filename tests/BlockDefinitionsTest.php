<?php

namespace BlokForge\Blocks\Tests;

use BlokForge\Blocks\Blocks\BlockDefinition;
use PHPUnit\Framework\TestCase;

/**
 * Every registered block definition must satisfy the contract:
 * unique key, non-empty title, valid field schema (unique names,
 * known field types, repeaters carry a nested schema, select has
 * options), and valid photo slots.
 */
class BlockDefinitionsTest extends TestCase
{
    private const FIELD_TYPES = [
        'text', 'textarea', 'wysiwyg', 'image', 'file', 'color', 'color_alpha',
        'select', 'link', 'toggle', 'action', 'form_ref', 'repeater',
    ];

    /** @return array<int, array{string, BlockDefinition}> */
    private function definitions(): array
    {
        $out = [];
        foreach (glob(__DIR__ . '/../src/Blocks/*Block.php') as $file) {
            $class = 'BlokForge\\Blocks\\Blocks\\' . basename($file, '.php');
            if ($class === BlockDefinition::class) {
                continue;
            }
            $out[] = [$class, new $class()];
        }
        $this->assertNotEmpty($out, 'No block definitions found');
        return $out;
    }

    public function test_all_definitions_have_unique_keys_and_titles(): void
    {
        $keys = [];
        foreach ($this->definitions() as [$class, $def]) {
            $this->assertNotEmpty($def->key(), $class);
            $this->assertNotContains($def->key(), $keys, "Duplicate block key: {$def->key()}");
            $keys[] = $def->key();
            $this->assertNotEmpty($def->title(), $class);
            $this->assertGreaterThanOrEqual(1, $def->dataVersion(), $class);
        }
        $this->assertCount(35, $keys, 'Expected 35 block definitions');
    }

    public function test_field_schemas_are_valid(): void
    {
        foreach ($this->definitions() as [$class, $def]) {
            $this->assertSchema($def->fields(), $class);
        }
    }

    public function test_photo_slots_are_valid(): void
    {
        foreach ($this->definitions() as [$class, $def]) {
            foreach ($def->photoSlots() as $field => $slot) {
                $this->assertGreaterThan(0, $slot['width'], "$class slot $field");
                $this->assertGreaterThan(0, $slot['height'], "$class slot $field");
                $this->assertContains($slot['fit'], ['cover', 'contain'], "$class slot $field");
            }
        }
    }

    private function assertSchema(array $fields, string $class, string $path = ''): void
    {
        $names = [];
        foreach ($fields as $field) {
            $this->assertArrayHasKey('name', $field, "$class $path");
            $this->assertNotContains($field['name'], $names, "$class $path duplicate field {$field['name']}");
            $names[] = $field['name'];
            $this->assertContains($field['type'] ?? '', self::FIELD_TYPES, "$class $path field {$field['name']}");
            if (($field['type'] ?? '') === 'select') {
                $this->assertNotEmpty($field['options'] ?? [], "$class $path select {$field['name']} needs options");
            }
            if (($field['type'] ?? '') === 'repeater') {
                $this->assertNotEmpty($field['fields'] ?? [], "$class $path repeater {$field['name']} needs nested fields");
                $this->assertSchema($field['fields'], $class, $path . $field['name'] . '.');
            }
        }
    }
}
