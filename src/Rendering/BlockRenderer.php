<?php

namespace BlokForge\Blocks\Rendering;

use BlokForge\Blocks\Data\UpgradesData;
use BlokForge\Blocks\Registry\BlockRegistry;
use Illuminate\Support\Facades\View;

/**
 * Front renderer. A block of an unknown type, or with data newer than
 * this package knows, is skipped silently on the front — the site never
 * breaks because of block data, and the data itself is never deleted.
 */
class BlockRenderer
{
    /** @param UpgradesData[] $upgraders */
    public function __construct(
        private BlockRegistry $registry,
        private array $upgraders = [],
    ) {}

    public function render(string $key, array $data): string
    {
        if (! $this->registry->has($key)) {
            return '';
        }

        $definition = $this->registry->get($key);
        $version = (int) ($data['_v'] ?? 1);

        if ($version > $definition->dataVersion()) {
            return ''; // created by a newer package version; leave data untouched
        }

        foreach ($this->upgraders as $upgrader) {
            if ($upgrader->blockKey() === $key && $upgrader->fromVersion() === $version) {
                $data = $upgrader->upgrade($data);
                $version++;
            }
        }

        return View::make($definition->frontView(), ['data' => $data, 'block' => $definition])->render();
    }
}
