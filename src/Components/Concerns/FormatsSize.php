<?php

declare(strict_types=1);

namespace DistortedFusion\BladeComponents\Components\Concerns;

trait FormatsSize
{
    /**
     * Formats bytes to a human readable format.
     *
     * @param int $bytes
     *
     * @return string
     */
    public static function formatBytes(int $bytes): string
    {
        $si_prefix = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

        // Only positive values have a logarithm that can be represented as an integer...
        $class = $bytes > 0 ? min((int) log($bytes, 1024), count($si_prefix) - 1) : 0;

        return sprintf('%1.2f', $bytes / pow(1024, $class)).' '.$si_prefix[$class];
    }
}
