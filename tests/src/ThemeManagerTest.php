<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\BladeComponents;
use DistortedFusion\BladeComponents\Enums\ThemeVariant;
use DistortedFusion\BladeComponents\Exceptions\InvalidThemeException;
use DistortedFusion\BladeComponents\Tests\Fixtures\CustomTheme;
use DistortedFusion\BladeComponents\Tests\Fixtures\LightOnlyTheme;
use DistortedFusion\BladeComponents\ThemeManager;
use DistortedFusion\BladeComponents\Themes\DefaultTheme;

const LIGHT_SELECTOR = ':root, .dark .inverse';
const DARK_SELECTOR = '.dark, .inverse';

it('uses the default theme', function () {
    expect(BladeComponents::defaultTheme())->toBe(DefaultTheme::class)
        ->and(ThemeManager::definitions())->toBe([
            LIGHT_SELECTOR => DefaultTheme::definitions(ThemeVariant::LIGHT),
            DARK_SELECTOR => DefaultTheme::definitions(ThemeVariant::DARK),
        ]);
});

it('can replace the default theme', function () {
    BladeComponents::setDefaultTheme(CustomTheme::class);

    expect(BladeComponents::defaultTheme())->toBe(CustomTheme::class)
        ->and(ThemeManager::definitions())->toBe([
            LIGHT_SELECTOR => ['primary' => 'hotpink'],
            DARK_SELECTOR => ['primary' => 'rebeccapurple'],
        ]);
});

it('can disable and re-enable the default theme', function () {
    BladeComponents::disableDefaultTheme();

    expect(BladeComponents::defaultTheme())->toBeNull()
        ->and(ThemeManager::definitions())->toBe([]);

    BladeComponents::disableDefaultTheme(false);

    expect(BladeComponents::defaultTheme())->toBe(DefaultTheme::class)
        ->and(ThemeManager::definitions())->not->toBe([]);
});

it('registers themes using a custom selector', function () {
    BladeComponents::disableDefaultTheme();
    BladeComponents::registerTheme(
        CustomTheme::class,
        fn (string $theme, ThemeVariant $variant) => '.custom-'.strtolower($variant->name)
    );

    expect(ThemeManager::definitions())->toBe([
        '.custom-light' => ['primary' => 'hotpink'],
        '.custom-dark' => ['primary' => 'rebeccapurple'],
    ]);
});

it('skips theme variants without definitions', function () {
    BladeComponents::disableDefaultTheme();
    BladeComponents::registerTheme(LightOnlyTheme::class);

    expect(ThemeManager::definitions())->toHaveKeys([LIGHT_SELECTOR])->toHaveCount(1);
});

it('merges definitions registered for the same selector', function () {
    BladeComponents::disableDefaultTheme();

    ThemeManager::register(['primary' => 'red', 'border' => 'blue']);
    ThemeManager::register(['primary' => 'green'], ':root');

    expect(ThemeManager::definitions())->toBe([
        ':root' => ['primary' => 'green', 'border' => 'blue'],
    ]);
});

it('rejects themes that do not implement the contract', function (string $method) {
    BladeComponents::$method(stdClass::class);
})->with(['registerTheme', 'setDefaultTheme'])
    ->throws(InvalidThemeException::class, 'Themes must implement the');

it('renders definitions as css variables', function () {
    BladeComponents::setDefaultTheme(CustomTheme::class);

    expect(ThemeManager::renderStyles())
        ->toContain(LIGHT_SELECTOR." {\n    --primary:hotpink;\n}")
        ->toContain(DARK_SELECTOR." {\n    --primary:rebeccapurple;\n}");
});

it('changes the style hash when the definitions change', function () {
    $hash = ThemeManager::hashStyles();

    expect(ThemeManager::hashStyles())->toBe($hash);

    ThemeManager::register(['primary' => 'red'], '.custom');

    expect(ThemeManager::hashStyles())->not->toBe($hash);
});
