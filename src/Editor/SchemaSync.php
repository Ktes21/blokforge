<?php

namespace BlokForge\Blocks\Editor;

use BlokForge\Blocks\Actions\ButtonAction;

/**
 * Schema-driven sync engine — replaces the legacy per-type parse chain.
 *
 * One engine converts editor form values to stored block data (fromForm)
 * and back (toForm) for EVERY block type, driven only by the field schema
 * of its definition. Adding a block type never touches this class.
 *
 * Rules:
 * - unknown input keys are dropped (raw presentational keys cannot enter data);
 * - defaults from the schema fill missing values;
 * - select falls back to its default when the value is not in options;
 * - color accepts only #rgb/#rrggbb/#rrggbbaa, anything else becomes default/null;
 * - action is kept only when its type is a known ButtonAction type;
 * - repeater recurses into nested schemas (links_accordion nests 2 levels);
 * - data is stamped with `_v` = the definition's data version by the caller.
 */
class SchemaSync
{
    public function fromForm(array $schema, array $input): array
    {
        $data = [];
        foreach ($schema as $field) {
            $name = $field['name'];
            $data[$name] = $this->convertIn($field, $input[$name] ?? null);
        }
        return $data;
    }

    public function toForm(array $schema, array $data): array
    {
        $values = [];
        foreach ($schema as $field) {
            $name = $field['name'];
            $values[$name] = $this->convertOut($field, $data[$name] ?? ($field['default'] ?? null));
        }
        return $values;
    }

    /** Laravel validation rules for a payload of blocks, keyed by schema. */
    public function validationRules(array $schema, string $prefix): array
    {
        $rules = [];
        foreach ($schema as $field) {
            if (! empty($field['rules'])) {
                $rules["{$prefix}.{$field['name']}"] = $field['rules'];
            }
            if (($field['type'] ?? null) === 'repeater') {
                foreach ($this->validationRules($field['fields'] ?? [], "{$prefix}.{$field['name']}.*") as $k => $v) {
                    $rules[$k] = $v;
                }
            }
        }
        return $rules;
    }

    private function convertIn(array $field, mixed $value): mixed
    {
        $type = $field['type'] ?? 'text';

        return match ($type) {
            'toggle' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'select' => $this->selectValue($field, $value),
            'color', 'color_alpha' => $this->colorValue($field, $value),
            'action' => $this->actionValue($value),
            'repeater' => $this->repeaterValue($field, $value),
            'text', 'textarea', 'wysiwyg', 'image', 'link', 'form_ref' => is_scalar($value) ? (string) $value : ($field['default'] ?? ''),
            default => $value ?? ($field['default'] ?? null),
        };
    }

    private function convertOut(array $field, mixed $value): mixed
    {
        if (($field['type'] ?? null) === 'repeater') {
            $rows = [];
            foreach ((array) ($value ?? []) as $row) {
                $rows[] = $this->toForm($field['fields'] ?? [], (array) $row);
            }
            return $rows;
        }
        return $value ?? ($field['default'] ?? null);
    }

    private function selectValue(array $field, mixed $value): mixed
    {
        $options = array_keys($field['options'] ?? []);
        return in_array($value, $options, true) || in_array((string) $value, $options, true)
            ? $value
            : ($field['default'] ?? ($options[0] ?? null));
    }

    private function colorValue(array $field, mixed $value): ?string
    {
        if (is_string($value) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value)) {
            return strtolower($value);
        }
        return $field['default'] ?? null;
    }

    private function actionValue(mixed $value): array
    {
        $value = (array) ($value ?? []);
        $action = [
            'type' => $value['action']['type'] ?? $value['type'] ?? ButtonAction::NONE,
            'value' => (string) ($value['action']['value'] ?? $value['value'] ?? ''),
        ];
        if (! ButtonAction::isValid($action)) {
            $action = ['type' => ButtonAction::NONE, 'value' => ''];
        }
        return ['text' => (string) ($value['text'] ?? ''), 'action' => $action];
    }

    private function repeaterValue(array $field, mixed $value): array
    {
        $rows = [];
        foreach ((array) ($value ?? []) as $row) {
            $rows[] = $this->fromForm($field['fields'] ?? [], (array) $row);
        }
        return $rows;
    }
}
