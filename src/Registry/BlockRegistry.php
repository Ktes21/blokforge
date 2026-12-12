<?php

namespace BlokForge\Blocks\Registry;

use BlokForge\Blocks\Blocks\BlockDefinition;
use InvalidArgumentException;

/**
 * Catalogue of block types. The editor, the modal and the renderer work
 * from this registry only — no per-type if-chains anywhere else.
 */
class BlockRegistry
{
    /** @var array<string, BlockDefinition> */
    private array $definitions = [];

    public function register(string $definitionClass): void
    {
        /** @var BlockDefinition $definition */
        $definition = new $definitionClass();
        $this->definitions[$definition->key()] = $definition;
    }

    /** @param string[] $definitionClasses */
    public function registerMany(array $definitionClasses): void
    {
        foreach ($definitionClasses as $class) {
            $this->register($class);
        }
    }

    public function get(string $key): BlockDefinition
    {
        if (! isset($this->definitions[$key])) {
            throw new InvalidArgumentException("Unknown block type: {$key}");
        }
        return $this->definitions[$key];
    }

    public function has(string $key): bool
    {
        return isset($this->definitions[$key]);
    }

    /** @return array<string, BlockDefinition> */
    public function all(): array
    {
        return $this->definitions;
    }

    /**
     * Types allowed for a carrier class, per config.
     *
     * @return string[]
     */
    public function allowedFor(?string $carrierClass): array
    {
        $allowed = $carrierClass
            ? config("constructor.allowed_blocks.{$carrierClass}")
            : null;

        return $allowed ?? array_keys($this->definitions);
    }
}
