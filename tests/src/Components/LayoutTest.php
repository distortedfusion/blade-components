<?php

declare(strict_types=1);

it('applies the container size and spacing', function () {
    expect(render('<x-container>Content</x-container>'))
        ->toContain('max-w-7xl', 'lg:px-8')
        ->and(render('<x-container size="md" spacing="none">Content</x-container>'))
        ->toContain('max-w-3xl')
        ->not->toContain('px-');
});

it('optionally wraps the content in a container', function (string $component) {
    expect(render("<x-$component>Content</x-$component>"))
        ->toContain('Content')
        ->not->toContain('data-slot="container"')
        ->and(render("<x-$component container=\"lg\">Content</x-$component>"))
        ->toContain('Content', 'data-slot="container"', 'max-w-5xl');
})->with(['header', 'main', 'footer']);

it('applies sticky and fixed states', function (string $component) {
    expect(render("<x-$component>Content</x-$component>"))->not->toMatch('/" (sticky|fixed)\b/')
        ->and(render("<x-$component sticky>Content</x-$component>"))->toMatch('/" sticky\b/')
        ->and(render("<x-$component fixed>Content</x-$component>"))->toMatch('/" fixed\b/');
})->with(['header', 'sidebar']);

it('renders the sidebar with a backdrop', function () {
    expect(render('<x-sidebar>Menu</x-sidebar>'))
        ->toContain('data-slot="sidebar-backdrop"', '<ddfsn-sidebar data-slot="sidebar"', 'Menu');
});

it('renders the sidebar toggle', function () {
    expect(render('<x-sidebar-toggle icon="heroicon-o-star" class="lg:hidden" />'))
        ->toStartWith('<button')
        ->toContain(e("\$dispatch('sidebar:toggle')"), 'aria-label="Toggle sidebar"', 'lg:hidden', iconMarkup('heroicon-o-star'));
});

it('replaces the sidebar toggle icon with the icon slot', function () {
    expect(render('<x-sidebar-toggle><x-slot:icon><b>Menu</b></x-slot></x-sidebar-toggle>'))
        ->toContain('<b>Menu</b>')
        ->not->toContain('<svg');
});

it('renders layout icons', function () {
    expect(render('<x-layout-icon icon="heroicon-o-star" style="outline" size="lg" />'))
        ->toContain('w-12', 'border-[var(--border)]', iconMarkup('heroicon-o-star'));
});
