<?php

namespace BlokForge\Blocks\Forms;

use InvalidArgumentException;

/**
 * The single registry of forms.
 *
 * The package ships one base form ("lead", from config). A project
 * developer adds a definition here — via config or register() in a
 * service provider — and the form automatically appears in every
 * "Form" select in the editor (button actions, cta_form block).
 * No editor or block changes are needed. External systems (Bitrix24,
 * a project CRM) plug in the same way: a definition whose handler
 * renders/submits through that system; the package knows nothing
 * about the specific CRM.
 */
class FormsRegistry
{
    /** @var array<string, array<string, mixed>> */
    private array $forms = [];

    public function register(string $key, array $definition): void
    {
        $definition['key'] = $key;
        $definition['title'] = $definition['title'] ?? $key;
        $this->forms[$key] = $definition;
    }

    public function has(string $key): bool
    {
        return isset($this->forms[$key]);
    }

    public function get(string $key): array
    {
        if (! $this->has($key)) {
            throw new InvalidArgumentException("Unknown form: {$key}");
        }
        return $this->forms[$key];
    }

    /** @return array<string, array<string, mixed>> key => definition (for editor selects) */
    public function all(): array
    {
        return $this->forms;
    }

    /** @return array<string, string> key => title */
    public function options(): array
    {
        return array_map(fn (array $f) => $f['title'], $this->forms);
    }
}
