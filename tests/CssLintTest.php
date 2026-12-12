<?php

namespace BlokForge\Blocks\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Package CSS rule (stage 1 acceptance): NO global selectors in the
 * front theme — every rule must live inside .cb-* classes (:root holds
 * only --cb-* variables). A global selector in a package stylesheet
 * restyles the whole host site; this test keeps it from coming back.
 */
class CssLintTest extends TestCase
{
    public function test_front_css_has_no_global_selectors(): void
    {
        $css = file_get_contents(__DIR__.'/../resources/assets/front/constructor.css');
        $css = preg_replace('#/\*.*?\*/#s', '', $css);

        preg_match_all('/(^|})\s*([^{}]+)\{/', $css, $m);
        foreach ($m[2] as $selectorGroup) {
            $selectorGroup = trim($selectorGroup);
            if ($selectorGroup === '' || str_starts_with($selectorGroup, '@')) {
                continue;
            }
            foreach (explode(',', $selectorGroup) as $selector) {
                $selector = trim($selector);
                $this->assertTrue(
                    str_starts_with($selector, '.cb-') || str_starts_with($selector, ':root'),
                    "Global selector found in front CSS: {$selector}"
                );
            }
        }
    }
}
