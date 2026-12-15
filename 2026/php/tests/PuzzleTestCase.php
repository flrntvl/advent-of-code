<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests;

use PHPUnit\Framework\TestCase;

abstract class PuzzleTestCase extends TestCase
{
    /**
     * Folder of the day in src/, e.g. "Day01".
     */
    abstract protected static function day(): string;

    protected static function loadFile(string $filename): string
    {
        $path = __DIR__ . '/../src/' . static::day() . '/' . $filename;

        if (!file_exists($path)) {
            self::markTestSkipped("$filename not found: puzzle files are not versioned");
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new \RuntimeException("Cannot read $path");
        }

        return $content;
    }
}
