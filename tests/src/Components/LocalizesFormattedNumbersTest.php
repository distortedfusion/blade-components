<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\Components\Concerns\LocalizesFormattedNumbers;

beforeEach(function () {
    $this->formatter = new class {
        use LocalizesFormattedNumbers;
    };
});

it('formats percentages', function () {
    expect($this->formatter->getPercentageFormatter()->format(0.256))->toBe('26%')
        ->and($this->formatter->getPercentageFormatter(precision: 1)->format(0.256))->toBe('25.6%');
});

it('prefers the provided locale over the application locale', function (string $method, string $expected) {
    $formatted = $this->formatter->$method(precision: 2, locale: 'de')->format(1234.5);

    // The formatter uses non-breaking spaces...
    expect(preg_replace('/\s+/u', ' ', $formatted))->toBe($expected);
})->with([
    ['getCurrencyFormatter', '1.234,50 €'],
    ['getDecimalNumberFormatter', '1.234,5'],
    ['getPercentageFormatter', '123.450 %'],
]);
