<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day03;

/**
 * Day 3: Foggy Forest
 *
 * @see https://adventofcode.com/2026/day/3
 */
final class Solution
{
    private const string TREE = '#';

    public function part1(string $input): int
    {
        $squareCount = 0;
        $grid = $this->parseGrid($input);
        $height = count($grid);
        $width = strlen($grid[0]);

        for ($row = 0; $row < $height; $row++) {
            for ($col = 0; $col < $width; $col++) {
                if (!$this->isTree($grid[$row][$col])) {
                    continue;
                }

                $squareCount += $this->countSquaresFromTopLeftCorner($grid, $row, $col, $height, $width);

            }
        }

        return $squareCount;
    }

    public function part2(string $input): int
    {
        $squareCount = 0;
        $grid = $this->parseGrid($input);
        $height = count($grid);
        $width = strlen($grid[0]);

        for ($row = 0; $row < $height; $row++) {
            for ($col = 0; $col < $width; $col++) {
                if (!$this->isTree($grid[$row][$col])) {
                    continue;
                }

                $squareCount += $this->countRotatedSquaresFromCorner($grid, $row, $col, $height, $width);
            }
        }

        return $squareCount;
    }

    /**
     * Splits the input into a list of rows (one string per line).
     *
     * @return list<string>
     */
    private function parseGrid(string $input): array
    {
        $rows = preg_split('/\R/', trim($input));

        if ($rows === false) {
            throw new \RuntimeException('Cannot split the input into rows');
        }

        return $rows;
    }

    private function isTree(string $cell): bool
    {
        return $cell === self::TREE;
    }

    /**
     * Counts the valid squares whose top-left corner is the cell ($row, $col).
     *
     * Tries every possible size (from 1 up to the largest that fits in the grid)
     * and only counts those where the 3 other corners are also trees.
     *
     * @param list<string> $grid
     */
    private function countSquaresFromTopLeftCorner(array $grid, int $row, int $col, int $height, int $width): int
    {
        $count = 0;

        $maxSize = $this->maxSquareSize($row, $col, $height, $width);

        for ($size = 1; $size <= $maxSize; $size++) {
            if (
                $this->isTree($grid[$row][$col + $size]) // top-right corner
                && $this->isTree($grid[$row + $size][$col]) // bottom-left corner
                && $this->isTree($grid[$row + $size][$col + $size]) // bottom-right corner
            ) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Returns the number of potential squares with ($row, $col) as the top-left corner.
     *
     * A square can only extend to the right and downward from this corner,
     * so there is one potential square per size, from 1 up to the distance
     * to the closest edge (bottom or right).
     */
    private function maxSquareSize(int $row, int $col, int $height, int $width): int
    {
        $lastRowIndex = $height - 1;
        $lastColumnIndex = $width - 1;

        $distanceToBottomEdge = $lastRowIndex - $row;
        $distanceToRightEdge = $lastColumnIndex - $col;

        return min($distanceToBottomEdge, $distanceToRightEdge);
    }

    /**
     * Counts the valid squares (rotated or not) starting from the corner ($row, $col).
     *
     * The first side goes $down rows down and $right columns right.
     * Only sides going right (and flat or downward) are tried,
     * so each square is counted exactly once.
     *
     * @param list<string> $grid
     */
    private function countRotatedSquaresFromCorner(array $grid, int $row, int $col, int $height, int $width): int
    {
        $count = 0;

        // Corner A is the starting cell ($row, $col)
        for ($down = 0; $row + $down < $height; $down++) {
            for ($right = 1; $col + $right < $width; $right++) {
                if (
                    $this->isTreeAt($grid, $row + $down, $col + $right)                   // B
                    && $this->isTreeAt($grid, $row + $down + $right, $col + $right - $down) // C
                    && $this->isTreeAt($grid, $row + $right, $col - $down)                  // D
                ) {
                    $count++;
                }
            }
        }

        return $count;
    }

    /**
     * Returns true if the cell exists in the grid and contains a tree.
     *
     * @param list<string> $grid
     */
    private function isTreeAt(array $grid, int $row, int $col): bool
    {
        if ($row < 0 || $row >= count($grid) || $col < 0 || $col >= strlen($grid[$row])) {
            return false;
        }

        return $this->isTree($grid[$row][$col]);
    }
}
