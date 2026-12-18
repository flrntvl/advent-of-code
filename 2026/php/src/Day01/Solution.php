<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day01;

use AdventOfCode\Year2026\Input;

/**
 * Day 1: Dusty Shed
 *
 * @see https://adventofcode.com/2026/day/1
 */
final class Solution
{
    public function part1(string $input): int
    {
        $occurrences = $this->countOccurrences($input);

        arsort($occurrences);

        return $this->productOfFirstIds($occurrences, 3);
    }

    public function part2(string $input): int
    {
        $occurrences = $this->countOccurrences($input);

        asort($occurrences);

        return $this->productOfFirstIds($occurrences, 3);
    }

    /**
     * Counts how many times each ID appears in the input.
     *
     * @return array<int, int> Occurrence count indexed by ID
     */
    private function countOccurrences(string $input): array
    {
        $lines = Input::lines($input);

        $occurrences = [];

        foreach ($lines as $line) {
            $value = (int) $line;

            if (!isset($occurrences[$value])) {
                $occurrences[$value] = 1;
            } else {
                $occurrences[$value]++;
            }
        }

        return $occurrences;
    }

    /**
     * Multiplies the first IDs of the given occurrence map.
     *
     * @param array<int, int> $occurrences Occurrence count indexed by ID, already sorted
     */
    private function productOfFirstIds(array $occurrences, int $length): int
    {
        $firstIds = array_slice(array_keys($occurrences), 0, $length);

        return (int) array_product($firstIds);
    }
}
