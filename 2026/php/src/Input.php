<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026;

/**
 * Helpers to parse puzzle inputs, shared by all days.
 */
final class Input
{
    /**
     * Splits the input into lines, whatever the line endings (\n, \r\n or \r).
     *
     * Leading and trailing blank lines are ignored.
     *
     * @return list<string>
     */
    public static function lines(string $input): array
    {
        $lines = preg_split('/\R/', trim($input));

        if ($lines === false) {
            throw new \RuntimeException('Cannot split the input into lines');
        }

        return $lines;
    }
}
