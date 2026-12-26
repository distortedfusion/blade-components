<?php

declare(strict_types=1);

namespace DistortedFusion\BladeComponents\Tests\Fixtures;

use DistortedFusion\BladeComponents\AssetManager;

/**
 * Uses fixture assets, the actual assets are only available after a build.
 */
class FixtureAssetManager extends AssetManager
{
    public static string $directory = 'assets';

    protected static function distPath(string $file): string
    {
        return __DIR__.'/'.static::$directory.'/'.$file;
    }
}
