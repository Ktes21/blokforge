<?php

namespace BlokForge\Blocks\Actions;

/**
 * A button in any block is a structured action, never a raw URL string.
 * Stored shape: ['type' => 'form', 'value' => 'lead'] etc. Because the
 * target is stored as a type + key, renaming a page or moving the site
 * to another domain does not break buttons.
 */
final class ButtonAction
{
    public const NONE = 'none';     // no button
    public const LINK = 'link';     // manual URL
    public const PAGE = 'page';     // project entity, via LinkProvider
    public const FORM = 'form';     // form key from the forms registry, opens as modal
    public const TEL = 'tel';       // phone number
    public const ANCHOR = 'anchor'; // anchor to another block on the same page
    public const FILE = 'file';     // media file download

    public const TYPES = [self::NONE, self::LINK, self::PAGE, self::FORM, self::TEL, self::ANCHOR, self::FILE];

    /**
     * Schema fragment reused by every block definition that has a button.
     *
     * Options per block (owner's spec, 2026-12-12):
     * - with_color: the editor may set this button's own color
     *   (intro, promo, contacts — but NOT e.g. photo_text);
     * - action_only: only the target is set, the label is fixed by the
     *   block (pricing uses «Выбрать»).
     */
    public static function field(string $name = 'button', bool $withColor = false, bool $actionOnly = false, string $fixedText = ''): array
    {
        return [
            'name' => $name,
            'type' => 'action',
            'label' => 'Кнопка',
            'types' => self::TYPES,
            'with_color' => $withColor,
            'action_only' => $actionOnly,
            'fixed_text' => $fixedText,
        ];
    }

    public static function isValid(array $action): bool
    {
        return isset($action['type']) && in_array($action['type'], self::TYPES, true);
    }
}
