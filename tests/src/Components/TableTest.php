<?php

declare(strict_types=1);

it('renders a table', function () {
    expect(render('<x-table container:class="max-h-10" class="table-auto">Rows</x-table>'))
        ->toMatch('/<div data-slot="table-container" class="[^"]*max-h-10"> <table data-slot="table" class="[^"]*table-auto">/')
        ->not->toContain('container:class');
});

it('passes the caption placement to the caption', function () {
    $template = '<x-table :caption="$caption"><x-table-caption>Users</x-table-caption></x-table>';

    expect(render($template, ['caption' => 'top']))->toContain('caption-top', 'mb-4')
        ->and(render($template, ['caption' => 'bottom']))->toContain('caption-bottom', 'mt-4');
});

it('passes the hover state to rows', function () {
    $template = '<x-table :hover="$hover"><x-table-body><x-table-row>Row</x-table-row></x-table-body></x-table>';

    expect(render($template, ['hover' => true]))->toContain(':hover&gt;*]')
        ->and(render($template, ['hover' => false]))->not->toContain(':hover&gt;*]');
});

it('highlights rows', function () {
    expect(render('<x-table-body>Rows</x-table-body>'))->not->toContain('nth-child')
        ->and(render('<x-table-body highlight="even">Rows</x-table-body>'))
        ->toContain('nth-child(even)')
        ->not->toContain('nth-child(odd)');
});

it('aligns cells', function (string $component, string $align, string $class) {
    expect(render("<x-$component align=\"$align\">Cell</x-$component>"))->toContain($class);
})->with(['table-head', 'table-cell'])->with([
    ['start', 'text-left'], ['center', 'text-center'], ['end', 'text-right'],
]);

it('supports sticky elements', function (string $component) {
    expect(render("<x-$component>Cell</x-$component>"))->not->toContain('sticky')
        ->and(render("<x-$component sticky>Cell</x-$component>"))->toContain('sticky');
})->with(['table-header', 'table-row', 'table-head', 'table-cell']);
