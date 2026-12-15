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

    /**
     * Loads one example from a file holding several examples separated by blank lines.
     *
     * @param int $index Zero-based position of the example in the file
     */
    protected static function loadExample(string $filename, int $index): string
    {
        $examples = preg_split('/\R\s*\R/', trim(self::loadFile($filename)));

        if ($examples === false || !isset($examples[$index])) {
            throw new \RuntimeException("Example #$index not found in $filename");
        }

        return $examples[$index];
    }

    /**
     * Loads the expected answer for the given part from answers.txt (one answer per line).
     */
    protected static function loadAnswer(int $part): int
    {
        $answers = explode("\n", trim(self::loadFile('answers.txt')));

        if (!isset($answers[$part - 1])) {
            self::markTestSkipped("No answer for part $part in answers.txt");
        }

        return (int) $answers[$part - 1];
    }
}
