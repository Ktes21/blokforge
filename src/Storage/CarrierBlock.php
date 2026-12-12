<?php

namespace BlokForge\Blocks\Storage;

/**
 * Default block model. The table is resolved per carrier relation:
 * Laravel sets it from the parent model convention; projects with a
 * custom table subclass this model and set $table.
 */
class CarrierBlock extends Block
{
    protected $table = 'page_blocks';
}
