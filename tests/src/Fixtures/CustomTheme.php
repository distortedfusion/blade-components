<?php

declare(strict_types=1);

namespace DistortedFusion\BladeComponents\Tests\Fixtures;

use DistortedFusion\BladeComponents\Contracts\ThemeContract;
use DistortedFusion\BladeComponents\Enums\ThemeVariable;
use DistortedFusion\BladeComponents\Enums\ThemeVariant;

class CustomTheme implements ThemeContract
{
    public static function definitions(ThemeVariant $variant): array
    {
        return match ($variant) {
            ThemeVariant::LIGHT => [ThemeVariable::PRIMARY->value => 'hotpink'],
            ThemeVariant::DARK => [ThemeVariable::PRIMARY->value => 'rebeccapurple'],
        };
    }
}
