<?php

namespace BlokForge\Blocks\Blocks;

/**
 * Contract of one block type. Everything the package needs — editor form,
 * preview, front rendering, data upgrades — derives from this definition.
 *
 * Field schema item shape:
 *   ['name' => 'title', 'type' => 'text', 'label' => 'Заголовок',
 *    'default' => '', 'required' => true, 'rules' => ['string', 'max:255']]
 * 'required' marks fields the editor must fill (photo, title); fields
 * without it are optional and the front renders gracefully without them.
 * Fields with a 'default' (e.g. a background) are never required.
 * Field types: text, textarea, wysiwyg, image (with a photo slot), color,
 * color_alpha, select, link, action (structured button), form_ref,
 * repeater (with nested 'fields'), toggle.
 *
 * Raw presentational keys in block data are forbidden: no free CSS, no
 * inline styles — only enumerated variants from the schema.
 */
abstract class BlockDefinition
{
    abstract public function key(): string;

    abstract public function title(): string;

    public function description(): string
    {
        return '';
    }

    /** Data schema version of this block type (stored as `_v` in block data). */
    public function dataVersion(): int
    {
        return 1;
    }

    /** @return array<int, array<string, mixed>> */
    abstract public function fields(): array;

    /**
     * Photo slots: field name => geometry the editor must respect.
     *
     * @return array<string, array{width:int, height:int, fit:string, hint:string}>
     */
    public function photoSlots(): array
    {
        return [];
    }

    /** Blade view of the base theme for this block. */
    public function frontView(): string
    {
        return 'blokforge::front.'.$this->key();
    }
}
