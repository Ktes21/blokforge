<?php

namespace BlokForge\Blocks\Storage;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Base model for carrier block tables (page_blocks, article_blocks, ...).
 * Tables share one shape: id, <owner>_id, type, order, data (JSON), is_active.
 * Block data carries its schema version in data._v.
 */
abstract class Block extends Model
{
    protected $guarded = [];

    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function dataVersion(): int
    {
        return (int) ($this->data['_v'] ?? 1);
    }
}
