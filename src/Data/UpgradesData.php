<?php

namespace BlokForge\Blocks\Data;

/**
 * Contract for a one-step data upgrader of one block type: data@vN -> data@vN+1.
 * Upgraders are pure functions. The package must be able to read data of
 * every previous schema version of its blocks; a chain of upgraders is
 * applied lazily on read/save and in bulk by the upgrade-data command.
 */
interface UpgradesData
{
    public function blockKey(): string;

    public function fromVersion(): int;

    public function upgrade(array $data): array;
}
