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
        $this->autofillAlt($schema, $data);
        return $data;
    }

    /**
     * Alt convention (owner's spec, 2026-12-12): every photo has an alt.
     * When the editor leaves `<image>_alt` empty, it is filled from the
     * sibling title/name automatically; a hand-written alt always wins.
     */
    private function autofillAlt(array $schema, array &$data): void
    {
        $names = array_column($schema, 'name');
        foreach ($schema as $field) {
            if (($field['type'] ?? null) !== 'image') {
                continue;
            }
            $altKey = $field['name'].'_alt';
            if (in_array($altKey, $names, true) && ($data[$altKey] ?? '') === '') {
                $data[$altKey] = (string) ($data['title'] ?? $data['name'] ?? '');
            }
        }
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
            $fieldRules = $field['rules'] ?? [];
            if (! empty($field['required'])) {
                // Required vs optional is part of the schema (owner's spec):
                // a required field must be filled; everything else may be
                // left empty and the front renders without it.
                $fieldRules = array_merge(['required'], array_diff($fieldRules, ['nullable']));
            }
            if ($fieldRules) {
                $rules["{$prefix}.{$field['name']}"] = array_values($fieldRules);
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
            'action' => $this->actionValue($field, $value),
            'repeater' => $this->repeaterValue($field, $value),
            'text', 'textarea', 'wysiwyg', 'image', 'file', 'link', 'form_ref' => is_scalar($value) ? (string) $value : ($field['default'] ?? ''),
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

    private function actionValue(array $field, mixed $value): array
    {
        $value = (array) ($value ?? []);
        $action = [
            'type' => $value['action']['type'] ?? $value['type'] ?? ButtonAction::NONE,
            'value' => (string) ($value['action']['value'] ?? $value['value'] ?? ''),
        ];
        if (! ButtonAction::isValid($action)) {
            $action = ['type' => ButtonAction::NONE, 'value' => ''];
        }
        $result = [
            'text' => ! empty($field['action_only'])
                ? (string) ($field['fixed_text'] ?? '')
                : (string) ($value['text'] ?? ''),
            'action' => $action,
        ];
        if (! empty($field['with_color'])) {
            $result['color'] = $this->colorValue([], $value['color'] ?? null);
        }
        return $result;
    }

    private function repeaterValue(array $field, mixed $value): array
    {
        $rows = [];
        foreach ((array) ($value ?? []) as $row) {
            $rows[] = $this->fromForm($field['fields'] ?? [], (array) $row);
        }
        if (! empty($field['max'])) {
            $rows = array_slice($rows, 0, (int) $field['max']);
        }
        return $rows;
    }
}
