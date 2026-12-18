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
        return self::loadAnswerFrom('answers.txt', $part - 1);
    }

    /**
     * Loads one expected answer from a file holding one answer per line.
     *
     * @param int $index Zero-based line of the answer in the file
     */
    protected static function loadAnswerFrom(string $filename, int $index): int
    {
        return (int) self::loadTextAnswerFrom($filename, $index);
    }

    /**
     * Same as loadAnswer(), for answers that are not numbers (e.g. coordinates).
     */
    protected static function loadTextAnswer(int $part): string
    {
        return self::loadTextAnswerFrom('answers.txt', $part - 1);
    }

    /**
     * Same as loadAnswerFrom(), for answers that are not numbers (e.g. coordinates).
     *
     * @param int $index Zero-based line of the answer in the file
     */
    protected static function loadTextAnswerFrom(string $filename, int $index): string
    {
        $answers = explode("\n", trim(self::loadFile($filename)));

        if (!isset($answers[$index])) {
            self::markTestSkipped("No answer #$index in $filename");
        }

        return $answers[$index];
    }
}
