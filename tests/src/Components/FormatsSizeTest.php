<?php

declare(strict_types=1);

use DistortedFusion\BladeComponents\Components\Concerns\FormatsSize;

it('formats bytes to a human readable size', function (int $bytes, string $expected) {
    $formatter = new class {
        use FormatsSize;
    };

    expect($formatter::formatBytes($bytes))->toBe($expected);
})->with([
    'negative' => [-2048, '-2048.00 B'],
    'zero' => [0, '0.00 B'],
    'single byte' => [1, '1.00 B'],
    'just below a kilobyte' => [1023, '1023.00 B'],
    'kilobyte' => [1024, '1.00 KB'],
    'fraction' => [1536, '1.50 KB'],
    'rounded fraction' => [1234567, '1.18 MB'],
    'megabyte' => [1024 ** 2, '1.00 MB'],
    'gigabyte' => [1024 ** 3, '1.00 GB'],
    'terabyte' => [1024 ** 4, '1.00 TB'],
    'petabyte' => [1024 ** 5, '1.00 PB'],
    'exabyte' => [1024 ** 6, '1.00 EB'],
    'largest integer' => [PHP_INT_MAX, '8.00 EB'],
]);
