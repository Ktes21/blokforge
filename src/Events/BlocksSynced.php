<?php

namespace BlokForge\Blocks\Events;

use Illuminate\Database\Eloquent\Model;

/**
 * Fired after a carrier's blocks are saved by the editor. Projects
 * subscribe for their own side effects (e.g. syncing an article's
 * description from its first text block) — that logic stays in the
 * project, never in the package.
 */
class BlocksSynced
{
    public function __construct(
        public Model $carrier,
        public string $carrierKey,
    ) {}
}
