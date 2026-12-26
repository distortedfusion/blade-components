<?php

declare(strict_types=1);

it('renders a button by default', function () {
    expect(render('<x-btn>Save</x-btn>'))
        ->toStartWith('<button type="button"')
        ->toEndWith('</button>')
        ->toContain('Save', 'data-style="primary"', 'data-size="default"')
        ->not->toContain('disabled="disabled"');
});

it('renders a link when a href is provided', function () {
    expect(render('<x-btn href="/users">Users</x-btn>'))
        ->toStartWith('<a href="/users"')
        ->toEndWith('</a>');
});

it('renders a disabled button instead of a link', function () {
    expect(render('<x-btn href="/users" disabled>Users</x-btn>'))
        ->toStartWith('<button')
        ->toContain('disabled="disabled"')
        ->not->toContain('/users');
});

it('passes attributes to the button', function () {
    expect(render('<x-btn type="submit" id="save" wire:click="save">Save</x-btn>'))
        ->toContain('type="submit"', 'id="save"', 'wire:click="save"');
});

it('renders the prefix and suffix around the content', function () {
    expect(render('<x-btn><x-slot:suffix><i>S</i></x-slot><x-slot:prefix><i>P</i></x-slot> Save</x-btn>'))
        ->toMatch('/<i>P<\/i>\s*Save\s*<i>S<\/i>/');
});

it('applies the size', function (string $size, string $class) {
    expect(render('<x-btn :size="$size">Save</x-btn>', ['size' => $size]))->toContain(' '.$class.' ');
})->with([
    ['lg', 'h-10'], ['default', 'h-9'], ['sm', 'h-8'],
    ['icon-lg', 'size-10'], ['icon', 'size-9'], ['icon-sm', 'size-8'],
]);

it('applies the style', function (string $style, string $class) {
    expect(render('<x-btn :style="$style">Save</x-btn>', ['style' => $style]))
        ->toContain('data-style="'.$style.'"', $class);
})->with([
    ['primary', 'text-[var(--primary-foreground)]'],
    ['secondary', 'text-[var(--secondary-foreground)]'],
    ['ghost', 'bg-transparent'],
    ['outline', 'border-[var(--border)]'],
    ['success', 'text-[var(--success-foreground)]'],
    ['info', 'text-[var(--info-foreground)]'],
    ['warning', 'text-[var(--warning-foreground)]'],
    ['danger', 'text-[var(--danger-foreground)]'],
]);

it('drops default classes when they are overridden', function () {
    expect(render('<x-btn class="px-1 pt-1 rounded-full">Save</x-btn>'))
        ->toContain('px-1 pt-1 rounded-full')
        ->not->toContain(' px-4 ', ' py-2 ', 'rounded-[var(--radius)]');
});
