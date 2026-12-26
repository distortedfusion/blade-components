<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\BladeComponents;

it('resolves aliases with the configured prefix', function (?string $prefix, string $expected) {
    config()->set('blade-components.prefix', $prefix);

    expect(BladeComponents::componentAliasWithPrefix('btn'))->toBe($expected);
})->with([
    'no prefix' => [null, 'btn'],
    'empty prefix' => ['', 'btn'],
    'blank prefix' => [' ', 'btn'],
    'prefix' => ['df', 'df-btn'],
]);

it('detects classes', function (string $method, ?string $class, bool $expected) {
    expect(BladeComponents::$method($class))->toBe($expected);
})->with([
    ['containsPaddingClass', null, false],
    ['containsPaddingClass', 'm-4 flex', false],
    ['containsPaddingClass', 'p-4', true],
    ['containsPaddingClass', 'px-4', true],
    ['containsPaddingClass', 'pt-4', true],

    ['containsHorizontalPaddingClass', null, false],
    ['containsHorizontalPaddingClass', 'py-4', false],
    ['containsHorizontalPaddingClass', 'px-4', true],
    ['containsHorizontalPaddingClass', 'pl-4', true],
    ['containsHorizontalPaddingClass', 'pr-4', true],

    ['containsVerticalPaddingClass', null, false],
    ['containsVerticalPaddingClass', 'px-4', false],
    ['containsVerticalPaddingClass', 'py-4', true],
    ['containsVerticalPaddingClass', 'pt-4', true],
    ['containsVerticalPaddingClass', 'pb-4', true],

    ['containsFontSizeClass', null, false],
    ['containsFontSizeClass', 'text-center', false],
    ['containsFontSizeClass', 'text-sm', true],
    ['containsFontSizeClass', 'text-2xl', true],

    ['containsFontWeightClass', null, false],
    ['containsFontWeightClass', 'font-sans', false],
    ['containsFontWeightClass', 'font-bold', true],
]);

it('can change the default icons', function (string $setter, string $getter, string $template) {
    $star = iconMarkup('heroicon-o-star');

    expect(render($template))
        ->toContain(iconMarkup(BladeComponents::$getter()))
        ->not->toContain($star);

    BladeComponents::$setter('heroicon-o-star');

    expect(BladeComponents::$getter())->toBe('heroicon-o-star')
        ->and(render($template))->toContain($star);
})->with([
    'accordion' => ['setDefaultAccordionIndicatorIcon', 'defaultAccordionIndicatorIcon', '<x-accordion-toggle>Toggle</x-accordion-toggle>'],
    'avatar' => ['setDefaultAvatarIcon', 'defaultAvatarIcon', '<x-avatar />'],
    'breadcrumb ellipsis' => ['setDefaultBreadcrumbEllipsisIcon', 'defaultBreadcrumbEllipsisIcon', '<x-breadcrumb-ellipsis />'],
    'breadcrumb separator' => ['setDefaultBreadcrumbSeparatorIcon', 'defaultBreadcrumbSeparatorIcon', '<x-breadcrumb-separator />'],
    'list group item' => ['setDefaultListGroupItemIndicatorIcon', 'defaultListGroupItemIndicatorIcon', '<x-list-group-item href="/">Item</x-list-group-item>'],
    'sidebar toggle' => ['setDefaultSidebarToggleIcon', 'defaultSidebarToggleIcon', '<x-sidebar-toggle />'],
]);

it('can change the default alert icons', function () {
    BladeComponents::setDefaultAlertIconForStyle('success', 'heroicon-o-star');
    BladeComponents::setDefaultAlertIcons(['danger' => 'heroicon-o-bolt', 'custom' => 'heroicon-o-heart']);

    expect(render('<x-alert style="success" />'))->toContain(iconMarkup('heroicon-o-star'))
        ->and(render('<x-alert style="danger" />'))->toContain(iconMarkup('heroicon-o-bolt'))
        ->and(render('<x-alert style="custom" />'))->toContain(iconMarkup('heroicon-o-heart'))
        ->and(render('<x-alert style="warning" />'))->toContain(iconMarkup('heroicon-o-exclamation-circle'));
});
