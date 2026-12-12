<?php

namespace BlokForge\Blocks\Storage;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Attach the constructor to a project model (carrier) in one line:
 *
 *   class Page extends Model { use HasBlocks; }
 *
 * The carrier's block model defaults to the package Block model bound
 * to the conventional `<carrier>_blocks` table; a project may override
 * blocksModel() when its table/model differs.
 */
trait HasBlocks
{
    public function blocks(): HasMany
    {
        return $this->hasMany($this->blocksModel(), $this->blocksOwnerKey());
    }

    protected function blocksModel(): string
    {
        return CarrierBlock::class;
    }

    protected function blocksOwnerKey(): string
    {
        return $this->getForeignKey();
    }

    public function activeBlocks(): HasMany
    {
        return $this->blocks()->where('is_active', true)->orderBy('order');
    }
}
