<?php

declare(strict_types=1);

namespace DistortedFusion\BladeComponents\Tests\Fixtures;

use DistortedFusion\BladeComponents\Contracts\ThemeContract;
use DistortedFusion\BladeComponents\Enums\ThemeVariable;
use DistortedFusion\BladeComponents\Enums\ThemeVariant;

class LightOnlyTheme implements ThemeContract
{
    public static function definitions(ThemeVariant $variant): array
    {
        return $variant === ThemeVariant::LIGHT
            ? [ThemeVariable::PRIMARY->value => 'hotpink']
            : [];
    }
}
