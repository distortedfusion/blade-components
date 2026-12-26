<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\Components\Text\DateTime;
use Illuminate\Support\Carbon;

it('renders headings', function () {
    expect(render('<x-heading>Hello World</x-heading>'))
        ->toStartWith('<h1')
        ->toEndWith('Hello World</h1>')
        ->toContain('id="hello-world"', 'font-medium')
        ->and(render('<x-heading :heading-level="4" id="custom">Hello</x-heading>'))
        ->toStartWith('<h4')
        ->toContain('id="custom"')
        ->and(render('<x-heading :as-heading="false">Hello</x-heading>'))->toStartWith('<div');
});

it('drops default heading classes when they are overridden', function () {
    expect(render('<x-heading size="lg">Hello</x-heading>'))->toContain('text-lg')
        ->and(render('<x-heading size="lg" class="text-3xl font-bold">Hello</x-heading>'))
        ->toContain('text-3xl font-bold')
        ->not->toContain('text-lg', 'font-medium');
});

it('renders paragraphs', function () {
    expect(render('<x-paragraph>Text</x-paragraph>'))
        ->toContain('text-base', 'text-[var(--foreground)]')
        ->and(render('<x-paragraph style="muted" size="sm">Text</x-paragraph>'))
        ->toContain('text-sm', 'text-[var(--muted-foreground)]')
        ->not->toContain('text-base')
        ->and(render('<x-paragraph size="none">Text</x-paragraph>'))->not->toContain('text-base');
});

it('formats numbers', function () {
    expect(strip_tags(render('<x-number :value="1234.567" />')))->toContain('1,235')
        ->and(render('<x-number :value="1234.567" :precision="2" unit="kg" />'))->toContain('1,234.57', '<span>kg</span>');
});

it('formats currency', function () {
    expect(render('<x-currency :value="1234.5" />'))->toContain('€1,234.50');
});

it('formats currency using the provided currency', function () {
    expect(render('<x-currency :value="1234.5" currency="USD" />'))->toContain('$1,234.50')->not->toContain('€');
});

it('formats numbers using the application locale', function () {
    $this->app->setLocale('nl');

    expect(render('<x-number :value="1234.567" :precision="2" />'))->toContain('1.234,57')
        ->and(render('<x-currency :value="1234.5" />'))->toContain('1.234,50');
});

it('formats dates', function () {
    $date = Carbon::parse('2026-01-02 15:04:00');
    $this->travelTo($date->copy()->addDay());

    expect(render('<x-date-time :date="$date" />', compact('date')))
        ->toContain('title="1 day ago"', 'Jan 2, 2026 &mdash; 15:04')
        ->and(render('<x-date-time :date="$date" format="Y-m-d" />', compact('date')))->toContain('> 2026-01-02 <')
        ->and(render('<x-date-time :date="$date" format="Y-m-d" human />', compact('date')))
        ->toContain('<time datetime="2026-01-02"', '> 1 day ago <');
});

it('can change the default date format', function () {
    DateTime::setDefaultFormat('d/m/Y');

    expect(render('<x-date-time :date="$date" />', ['date' => Carbon::parse('2026-01-02')]))->toContain('02/01/2026');
});

it('renders preformatted text', function () {
    expect(render('<x-pre>code</x-pre>'))
        ->toMatch('/<pre [^>]*>code<\/pre>/')
        ->not->toContain('<button')
        ->and(render('<x-pre with-copy copy-label="Copy me" copied-label="Done">code</x-pre>'))
        ->toContain('<button', 'Copy me', "'copiedLabel': 'Done'");
});

it('renders descriptions', function () {
    expect(render('<x-description title="Name">Jane</x-description>'))
        ->toMatch('/<dt[^>]*>Name<\/dt> <dd>Jane<\/dd>/');
});

it('toggles the scrollbar of preformatted text', function () {
    expect(render('<x-pre>code</x-pre>'))->toContain('[scrollbar-width:_thin]')
        ->and(render('<x-pre :scrollbar="false">code</x-pre>'))->toContain('[scrollbar-width:_none]');
});
