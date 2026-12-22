<?php

namespace BlokForge\Blocks\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Regression test for the v1.0.0 demo 500 (2026-12-22): Blade does not
 * compile a directive whose `@` follows a word character, so
 * `@endif@if` left an orphan endif and the view died with ParseError.
 * Every directive in every view must be preceded by whitespace, a
 * quote, a bracket or a similar non-word character — never by a letter.
 */
class BladeDirectivesTest extends TestCase
{
    public function test_no_directive_follows_a_word_character(): void
    {
        $files = glob(__DIR__ . '/../resources/views/**/*.blade.php');
        $files = array_merge($files, glob(__DIR__ . '/../resources/views/*.blade.php'));
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $this->assertDoesNotMatchRegularExpression(
                '/[A-Za-z0-9_]@(if|foreach|endif|endforeach|else|elseif|isset|empty|for|while|switch|unless|include|extends|yield|error|auth|guest|can|push|once|section|php|component|slot|verbatim|method|csrf|json|checked|selected|disabled|required|lang|production|env|hasSection|stack|each)\b/',
                $content,
                basename($file) . ' has a directive right after a word character'
            );
        }
    }
}
