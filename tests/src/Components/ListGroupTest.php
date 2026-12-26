<?php

declare(strict_types=1);

it('renders an item without an indicator', function () {
    expect(render('<x-list-group-item>Item</x-list-group-item>'))
        ->toContain('Item')
        ->not->toContain('<a ', '<button', '<svg');
});

it('renders a dash when the item is empty', function () {
    expect(render('<x-list-group-item></x-list-group-item>'))->toContain('&mdash;');
});

it('renders a link item', function () {
    expect(render('<x-list-group-item href="/users" target="_blank">Users</x-list-group-item>'))
        ->toContain('<a href="/users" target="_blank"')
        ->not->toContain('<button');
});

it('renders a button item', function (string $template) {
    expect(render($template))
        ->toContain('<button type="submit"')
        ->not->toContain('<a ');
})->with([
    '<x-list-group-item button type="submit">Save</x-list-group-item>',
    '<x-list-group-item button type="submit" href="/users">Save</x-list-group-item>',
    '<x-list-group.item-btn type="submit">Save</x-list-group.item-btn>',
]);

it('moves interaction attributes to the indicator', function () {
    [$container, $indicator] = explode('<button', render(
        '<x-list-group-item button id="item" wire:click="save" x-on:click="open">Save</x-list-group-item>'
    ));

    expect($container)->toContain('id="item"')->not->toContain('wire:click', 'x-on:click')
        ->and($indicator)->toContain('wire:click="save"', 'x-on:click="open"')->not->toContain('id="item"');
});

it('renders the title, description and icons', function () {
    expect(render('<x-list-group-item href="/" title="Title" description="Text" icon="heroicon-o-star" indicator-icon="heroicon-o-bolt">Item</x-list-group-item>'))
        ->toContain('Title', 'Text', 'Item', iconMarkup('heroicon-o-star'), iconMarkup('heroicon-o-bolt'));
});

it('conditionally wraps the content', function () {
    expect(render('<x-list-group-item title="Title">Item</x-list-group-item>'))->not->toContain('flex-wrap')
        ->and(render('<x-list-group-item title="Title" wrap>Item</x-list-group-item>'))->toContain('flex-wrap');
});

it('passes the list group style to its items', function () {
    $template = '<x-list-group :style="$style"><x-list-group-item href="/">Item</x-list-group-item></x-list-group>';

    expect(render($template, ['style' => 'default']))
        ->toContain('data-style="default"', '-inset-x-3')
        ->and(render($template, ['style' => 'pills']))
        ->toContain('data-style="pills"', 'inset-x-1')
        ->not->toContain('-inset-x-3');
});

it('replaces the indicator icon with the indicator slot', function () {
    expect(render('<x-list-group-item href="/">Item <x-slot:indicator><b>Go</b></x-slot></x-list-group-item>'))
        ->toContain('<b>Go</b>')
        ->not->toContain('<svg');
});
