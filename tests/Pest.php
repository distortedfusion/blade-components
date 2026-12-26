<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\Tests\TestCase;

pest()->extend(TestCase::class)->in('src');

/**
 * Render a Blade template and collapse all whitespace, so assertions don't
 * depend on the formatting of the component views.
 *
 * @param string $template
 * @param array  $data
 */
function render(string $template, array $data = []): string
{
    return trim(preg_replace('/\s+/u', ' ', (string) test()->blade($template, $data)));
}

/**
 * Get the inner markup of an icon, used to determine which icon is rendered.
 *
 * @param string $icon
 */
function iconMarkup(string $icon): string
{
    preg_match('/<svg[^>]*>(.*)<\/svg>/s', svg($icon)->toHtml(), $matches);

    return trim(preg_replace('/\s+/', ' ', $matches[1]));
}
