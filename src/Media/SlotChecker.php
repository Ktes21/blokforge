<?php

namespace BlokForge\Blocks\Media;

/**
 * Pure geometry check for photo slots: warns (never blocks) when an
 * uploaded photo is smaller than the slot it will fill, so the editor
 * can show "photo is smaller than recommended" instead of the layout
 * silently degrading later.
 */
class SlotChecker
{
    /**
     * @param array{width:int, height:int, fit:string, hint:string}|null $slot
     * @return string[] warnings (empty = fine)
     */
    public function check(?array $slot, int $imageWidth, int $imageHeight): array
    {
        if (! $slot || $imageWidth <= 0 || $imageHeight <= 0) {
            return [];
        }
        $warnings = [];
        if ($imageWidth < $slot['width'] || $imageHeight < $slot['height']) {
            $warnings[] = "Фото {$imageWidth}×{$imageHeight} меньше рекомендуемого размера слота {$slot['width']}×{$slot['height']} — на больших экранах может потерять резкость.";
        }
        return $warnings;
    }
}
