<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\LayoutServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

// Read directly from the file, datasets are resolved before the application boots.
$components = (require __DIR__.'/../../config/blade-components.php')['components'];

// Minimal data for the components that can't be rendered without attributes.
$requirements = [
    'currency' => ':value="1"',
    'date-time' => ':date="now()"',
    'description' => 'title="Title"',
    'empty' => 'title="Title"',
    'layout-icon' => 'icon="heroicon-o-star"',
    'layout.icon' => 'icon="heroicon-o-star"',
    'list-group.precomposed.title' => 'title="Title"',
    'number' => ':value="1"',
];

it('registers and renders every configured component', function (string $alias) use ($components, $requirements) {
    expect(Blade::getClassComponentAliases())->toHaveKey($alias, $components[$alias])
        ->and(render('<x-'.$alias.' '.($requirements[$alias] ?? '').'>Content</x-'.$alias.'>'))->toStartWith('<');
})->with(array_keys($components));

it('renders nested components when a prefix is configured', function (string $alias) use ($components, $requirements) {
    $blade = $this->app->make('blade.compiler');

    // Drop the unprefixed aliases, internal usages without a prefix should fail...
    (function () use ($components) {
        $this->classComponentAliases = array_diff_key($this->classComponentAliases, $components);
    })->call($blade);

    config()->set('blade-components.prefix', 'df');
    (new LayoutServiceProvider($this->app))->register();

    expect($blade->getClassComponentAliases())->not->toHaveKey($alias)->toHaveKey('df-'.$alias)
        ->and(render('<x-df-'.$alias.' '.($requirements[$alias] ?? '').'>Content</x-df-'.$alias.'>'))->toStartWith('<');
})->with(array_keys($components));

it('offers the config and views for publishing', function (string $group, string $source) {
    $paths = ServiceProvider::pathsToPublish(LayoutServiceProvider::class, $group);

    expect($paths)->toHaveCount(1)
        ->and(realpath(array_key_first($paths)))->toBe(realpath(__DIR__.'/../../'.$source));
})->with([
    ['blade-components-config', 'config/blade-components.php'],
    ['blade-components-views', 'resources/views'],
]);
