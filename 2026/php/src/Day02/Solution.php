<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day02;

/**
 * Day 2: Fulminating Farmland
 *
 * @see https://adventofcode.com/2026/day/2
 */
final class Solution
{
    private const string WAYPOINTS = 'roygbv';

    public function part1(string $input): int
    {
        $currentColor = 'r';

        $totalDistance = 0;

        $destinations = $this->parseProgram($input);

        foreach ($destinations as $targetColor) {
            $totalDistance += $this->distanceTo($currentColor, $targetColor);
            $currentColor = $targetColor;
        }

        return $totalDistance;
    }

    public function part2(string $input): int
    {
        $currentColor = 'r';

        $totalDistance = 0;

        $bag = array_count_values($this->parseProgram($input));

        while (!empty($bag)) {
            $targetColor = $this->pickFarthestColor($bag, $currentColor);

            $totalDistance += $this->distanceTo($currentColor, $targetColor);
            $currentColor = $targetColor;

            $bag[$targetColor]--;
            if ($bag[$targetColor] === 0) {
                unset($bag[$targetColor]);
            }
        }

        return $totalDistance;
    }

    /**
     * Splits the robot's program into its color instructions, e.g. "rybryb" => ['r', 'y', 'b', 'r', 'y', 'b'].
     *
     * @return list<string>
     */
    private function parseProgram(string $input): array
    {
        return str_split(trim($input));
    }

    private function distanceTo(string $currentColor, string $targetColor): int
    {
        $fromIndex = strpos(self::WAYPOINTS, $currentColor);
        $toIndex = strpos(self::WAYPOINTS, $targetColor);

        $distance = $toIndex - $fromIndex;

        if ($distance <= 0) {
            $distance += strlen(self::WAYPOINTS);
        }

        return $distance;
    }

    /**
     * @param array<string, int> $bag Remaining count of each color
     */
    private function pickFarthestColor(array $bag, string $currentColor): string
    {
        $bestColor = null;
        $bestDistance = 0;

        foreach (array_keys($bag) as $color) {
            $distance = $this->distanceTo($currentColor, $color);

            if ($distance > $bestDistance) {
                $bestDistance = $distance;
                $bestColor = $color;
            }
        }

        if ($bestColor === null) {
            throw new \RuntimeException('No color found in bag');
        }

        return $bestColor;
    }
}
