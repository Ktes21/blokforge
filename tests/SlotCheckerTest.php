<?php

namespace BlokForge\Blocks\Tests;

use BlokForge\Blocks\Media\SlotChecker;
use PHPUnit\Framework\TestCase;

class SlotCheckerTest extends TestCase
{
    public function test_warns_when_photo_smaller_than_slot(): void
    {
        $checker = new SlotChecker();
        $warnings = $checker->check(['width' => 1400, 'height' => 600, 'fit' => 'cover', 'hint' => ''], 800, 400);
        $this->assertCount(1, $warnings);
    }

    public function test_no_warning_when_photo_fits(): void
    {
        $checker = new SlotChecker();
        $this->assertSame([], $checker->check(['width' => 1400, 'height' => 600, 'fit' => 'cover', 'hint' => ''], 1600, 900));
        $this->assertSame([], $checker->check(null, 10, 10));
    }
}
