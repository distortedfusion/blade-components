<?php

declare(strict_types=1);

it('renders accordion state', function () {
    expect(render('<x-accordion>Items</x-accordion>'))
        ->toContain('exclusive: false', 'transition: true')
        ->and(render('<x-accordion exclusive :transition="false">Items</x-accordion>'))
        ->toContain('exclusive: true', 'transition: false')
        ->and(render('<x-accordion-item>Item</x-accordion-item>'))->toContain('itemExpanded: false')
        ->and(render('<x-accordion-item expanded>Item</x-accordion-item>'))->toContain('itemExpanded: true');
});

it('passes the accordion transition to its content', function () {
    $template = '<x-accordion :transition="$transition"><x-accordion-content>Content</x-accordion-content></x-accordion>';

    expect(render($template, ['transition' => true]))->not->toContain('x-collapse.duration.0ms')
        ->and(render($template, ['transition' => false]))->toContain('x-collapse.duration.0ms');
});

it('renders an accordion title as toggle with heading', function () {
    expect(render('<x-accordion-title indicator-icon="heroicon-o-star">Question</x-accordion-title>'))
        ->toContain('data-slot="accordion-toggle"', '<h3', 'Question', iconMarkup('heroicon-o-star'));
});

it('replaces the accordion toggle icon with the indicator slot', function () {
    expect(render('<x-accordion-toggle>Toggle<x-slot:indicator><b>+</b></x-slot></x-accordion-toggle>'))
        ->toContain('<b>+</b>')
        ->not->toContain('<svg');
});

it('passes the indicator slot from the accordion title to the toggle', function () {
    expect(render('<x-accordion-title>Question<x-slot:indicator><b>+</b></x-slot></x-accordion-title>'))
        ->toContain('Question', '<b>+</b>')
        ->not->toContain('<svg');
});

it('renders alerts', function () {
    expect(render('<x-alert>Message</x-alert>'))
        ->toContain('role="alert"', 'Message', 'bg-[var(--accent)]', iconMarkup('heroicon-o-information-circle'))
        ->not->toContain('font-semibold')
        ->and(render('<x-alert title="Oops" style="danger" icon="heroicon-o-star">Message</x-alert>'))
        ->toContain('Oops', 'text-[var(--danger-foreground)]', iconMarkup('heroicon-o-star'))
        ->and(render('<x-alert style="unknown">Message</x-alert>'))->not->toContain('<svg');
});

it('renders avatars', function () {
    expect(render('<x-avatar />'))
        ->toContain('data-size="default"', 'rounded-[var(--radius-inner)]')
        ->not->toContain('<img')
        ->and(render('<x-avatar src="/a.png" srcset="/a@2x.png 2x" alt="Jane" size="lg" circle />'))
        ->toContain('src="/a.png"', 'srcset="/a@2x.png 2x"', 'alt="Jane"', 'data-size="lg"', 'rounded-full')
        ->and(render('<x-avatar src="/a.png" />'))->not->toContain('srcset');
});

it('replaces the avatar icon with the icon slot', function () {
    expect(render('<x-avatar><x-slot:icon><b>JD</b></x-slot></x-avatar>'))
        ->toContain('<b>JD</b>')
        ->not->toContain('<svg');
});

it('renders badges', function (string $style) {
    expect(render('<x-badge :style="$style"><x-slot:icon><i>!</i></x-slot> New</x-badge>', ['style' => $style]))
        ->toContain('text-[var(--'.$style.'-foreground)]', '<i>!</i>', 'New');
})->with(['primary', 'secondary', 'success', 'info', 'warning', 'danger']);

it('renders breadcrumb items', function () {
    expect(render('<x-breadcrumb-item>Home</x-breadcrumb-item>'))
        ->toContain('<span', 'text-[var(--muted-foreground)]')
        ->not->toContain('<a ')
        ->and(render('<x-breadcrumb-item href="/home" active>Home</x-breadcrumb-item>'))
        ->toContain('<a href="/home"', 'font-semibold')
        ->not->toContain('<span');
});

it('renders cards', function () {
    expect(render('<x-card>Content</x-card>'))
        ->toContain('bg-[var(--card)]', ' py-4 ', 'border border-[var(--border)]')
        ->and(render('<x-card style="muted" class="p-8">Content</x-card>'))
        ->toContain('bg-[var(--muted)]', 'p-8')
        ->not->toContain(' py-4 ')
        ->and(render('<x-card-body class="px-8">Content</x-card-body>'))->not->toContain('px-4')
        ->and(render('<x-card-header>Title<x-slot:action><b>Edit</b></x-slot></x-card-header>'))->toContain('Title', '<b>Edit</b>');
});

it('renders card titles as heading', function () {
    expect(render('<x-card-title>Title</x-card-title>'))->toStartWith('<h3')
        ->and(render('<x-card-title :heading-level="2">Title</x-card-title>'))->toStartWith('<h2')
        ->and(render('<x-card-title :as-heading="false">Title</x-card-title>'))->toStartWith('<div');
});

it('passes attributes to the card title heading', function () {
    expect(render('<x-card-title id="custom" class="font-bold">Title</x-card-title>'))
        ->toContain('id="custom"', 'font-bold')
        ->not->toContain('id="title"', 'font-medium');
});

it('renders empty states', function () {
    expect(render('<x-empty title="Nothing here" />'))
        ->toContain('Nothing here')
        ->not->toContain('<svg', 'data-slot="paragraph"', 'data-slot="empty-content"')
        ->and(render('<x-empty title="Nothing here" description="Try again" icon="heroicon-o-star">Content</x-empty>'))
        ->toContain('Try again', 'data-slot="paragraph"', 'data-slot="empty-content"', iconMarkup('heroicon-o-star'))
        ->and(render('<x-empty title="T"><x-slot:icon><i>!</i></x-slot><x-slot:description><b>Slot</b></x-slot></x-empty>'))
        ->toContain('<i>!</i>', '<b>Slot</b>');
});

it('renders progress', function () {
    expect(render('<x-progress-bar />'))->toContain('width: 0%;')
        ->and(render('<x-progress-bar :progress="42" size="lg" />'))->toContain('width: 42%;', 'h-4');
});

it('renders separators', function () {
    expect(render('<x-separator />'))
        ->toContain('data-orientation="horizontal"', 'h-px')
        ->not->toContain('separator-arm"')
        ->and(render('<x-separator vertical>Ignored</x-separator>'))
        ->toContain('data-orientation="vertical"', 'w-px')
        ->not->toContain('Ignored')
        ->and(substr_count(render('<x-separator>Or</x-separator>'), 'data-slot="separator-arm"'))->toBe(2);
});

it('renders stacks', function () {
    expect(render('<x-stack>Items</x-stack>'))->toContain('data-order="asc"')
        ->and(render('<x-stack reverse>Items</x-stack>'))->toContain('data-order="desc"', 'flex-col-reverse');
});

it('styles loading indicators', function (string $component, string $style) {
    expect(render('<x-'.$component.' :style="$style" />', ['style' => $style]))->toContain('[var(--'.$style.')]');
})->with(['pulser', 'spinner', 'three-dot'])->with(['primary', 'success', 'info', 'warning', 'danger']);

it('pauses transitions during appearance changes', function (string $component) {
    expect(htmlspecialchars_decode(render('<x-'.$component.'>Content</x-'.$component.'>')))
        ->toContain('[[data-ddfsn-pause-transitions]_&]:transition-none');
})->with(['btn', 'table-head', 'table-cell', 'progress-bar']);
