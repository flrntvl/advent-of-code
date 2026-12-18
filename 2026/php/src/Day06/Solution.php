<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day06;

use AdventOfCode\Year2026\Input;

/**
 * Day 6: Obscured Airfield
 *
 * @see https://adventofcode.com/2026/day/6
 */
final class Solution
{
    private const int CORNER_CONNECTIONS = 2;
    private const int INTERIOR_CONNECTIONS = 4;

    /**
     * The 8 ways to rotate or flip a square grid, applied to a [row, column] position:
     * [swap row and column, sign of the 1st coordinate, sign of the 2nd coordinate].
     *
     * Negative coordinates are fine: the offset added afterwards moves the whole grid back.
     */
    private const array ORIENTATIONS = [
        [false, 1, 1],
        [false, 1, -1],
        [false, -1, 1],
        [false, -1, -1],
        [true, 1, 1],
        [true, 1, -1],
        [true, -1, 1],
        [true, -1, -1],
    ];

    public function part1(string $input): int
    {
        $neighbors = $this->parseNeighbors($input);
        $grid = $this->buildGrid($neighbors);

        $center = intdiv(count($grid) - 1, 2);

        return $grid[$center][$center];
    }

    /**
     * Returns the "x,y" coordinates of the searched light, once the grid is oriented
     * so that the fixed lights are at their required coordinates.
     *
     * @param string $setup One fixed light per line ("ID x,y"), then the ID of the searched light
     */
    public function part2(string $input, string $setup): string
    {
        $grid = $this->buildGrid($this->parseNeighbors($input));
        $positions = $this->locateLights($grid);
        [$fixedCoordinates, $searchedId] = $this->parseSetup($setup);

        foreach (self::ORIENTATIONS as $orientation) {
            $offset = $this->findOffset($positions, $fixedCoordinates, $orientation);

            if ($offset !== null) {
                [$first, $second] = $this->orient($positions[$searchedId], $orientation);

                return ($first + $offset[0]) . ',' . ($second + $offset[1]);
            }
        }

        throw new \RuntimeException('No orientation puts the fixed lights at their coordinates');
    }

    /**
     * Builds the list of connected lights for each light, e.g. "5-7,6,2" => 5 is connected to 7, 6 and 2.
     *
     * Connections go both ways: each one is added to both lights.
     *
     * @return array<int, list<int>> Light ID => IDs of the connected lights
     */
    private function parseNeighbors(string $input): array
    {
        $neighbors = [];

        foreach (Input::lines($input) as $line) {
            [$lightLabel, $connectedList] = explode('-', $line);
            $lightId = (int) $lightLabel;

            foreach (explode(',', $connectedList) as $connectedLabel) {
                $connectedId = (int) $connectedLabel;

                $neighbors[$lightId][] = $connectedId;
                $neighbors[$connectedId][] = $lightId;
            }
        }

        return $neighbors;
    }

    /**
     * Reads the required coordinates of the fixed lights, e.g. "1 47,30" => light 1 goes at 47,30,
     * then the ID of the searched light on the last line.
     *
     * @return array{array<int, array{int, int}>, int} [light ID => [x, y], searched light ID]
     */
    private function parseSetup(string $setup): array
    {
        $lines = Input::lines($setup);
        $searchedId = (int) array_pop($lines);

        $fixedCoordinates = [];

        foreach ($lines as $line) {
            [$lightLabel, $coordinatesLabel] = explode(' ', $line);
            [$xLabel, $yLabel] = explode(',', $coordinatesLabel);

            $fixedCoordinates[(int) $lightLabel] = [(int) $xLabel, (int) $yLabel];
        }

        return [$fixedCoordinates, $searchedId];
    }

    /**
     * Places every light in the grid, starting from a corner in [0][0].
     *
     * The first row follows the border from that corner. Each next row is then
     * filled cell by cell: the light below a placed light is its only neighbor
     * that is not placed yet.
     *
     * @param array<int, list<int>> $neighbors
     *
     * @return list<list<int>> Row => column => light ID
     */
    private function buildGrid(array $neighbors): array
    {
        $size = (int) sqrt(count($neighbors));

        $corner = $this->findCorner($neighbors);
        $placed = [$corner => true];

        $firstRow = [$corner];

        for ($column = 1; $column < $size; $column++) {
            $previous = $firstRow[$column - 1];
            $next = $this->findUnplacedBorderNeighbor($neighbors, $previous, $placed);

            $firstRow[] = $next;
            $placed[$next] = true;
        }

        $grid = [$firstRow];

        for ($row = 1; $row < $size; $row++) {
            $currentRow = [];

            foreach ($grid[$row - 1] as $lightAbove) {
                $light = $this->findUnplacedNeighbor($neighbors, $lightAbove, $placed);

                $currentRow[] = $light;
                $placed[$light] = true;
            }

            $grid[] = $currentRow;
        }

        return $grid;
    }

    /**
     * Returns the ID of any corner light, i.e. a light with only 2 connections.
     *
     * @param array<int, list<int>> $neighbors
     */
    private function findCorner(array $neighbors): int
    {
        foreach ($neighbors as $lightId => $connectedIds) {
            if (count($connectedIds) === self::CORNER_CONNECTIONS) {
                return $lightId;
            }
        }

        throw new \RuntimeException('No corner found');
    }

    /**
     * Returns the only neighbor of the given light ($lightId) that is not placed in the grid yet.
     *
     * @param array<int, list<int>> $neighbors
     * @param array<int, true> $placed Light ID => true, for the lights already in the grid
     */
    private function findUnplacedNeighbor(array $neighbors, int $lightId, array $placed): int
    {
        foreach ($neighbors[$lightId] as $connectedId) {
            if (!isset($placed[$connectedId])) {
                return $connectedId;
            }
        }

        throw new \RuntimeException("No unplaced neighbor for light $lightId");
    }

    /**
     * Returns the neighbor of the given light ($lightId) that is not placed in the grid yet
     * and lies on the border of the grid.
     *
     * @param array<int, list<int>> $neighbors
     * @param array<int, true> $placed Light ID => true, for the lights already in the grid
     */
    private function findUnplacedBorderNeighbor(array $neighbors, int $lightId, array $placed): int
    {
        foreach ($neighbors[$lightId] as $connectedId) {
            if (!isset($placed[$connectedId]) && $this->isOnBorder($neighbors, $connectedId)) {
                return $connectedId;
            }
        }

        throw new \RuntimeException("No unplaced border neighbor for light $lightId");
    }

    /**
     * A light is on the border of the grid when it has fewer than 4 connections.
     *
     * @param array<int, list<int>> $neighbors
     */
    private function isOnBorder(array $neighbors, int $lightId): bool
    {
        return count($neighbors[$lightId]) < self::INTERIOR_CONNECTIONS;
    }

    /**
     * Inverts the grid, to find where a light is from its ID.
     *
     * @param list<list<int>> $grid
     *
     * @return array<int, array{int, int}> Light ID => [row, column]
     */
    private function locateLights(array $grid): array
    {
        $positions = [];

        foreach ($grid as $row => $lights) {
            foreach ($lights as $column => $lightId) {
                $positions[$lightId] = [$row, $column];
            }
        }

        return $positions;
    }

    /**
     * Returns the offset that moves the oriented grid so that every fixed light lands
     * on its required coordinates, or null if this orientation cannot do it.
     *
     * The first fixed light gives the offset, the other ones check it.
     *
     * @param array<int, array{int, int}> $positions Light ID => [row, column]
     * @param array<int, array{int, int}> $fixedCoordinates Light ID => required [x, y]
     * @param array{bool, int, int} $orientation One of self::ORIENTATIONS
     *
     * @return array{int, int}|null
     */
    private function findOffset(array $positions, array $fixedCoordinates, array $orientation): ?array
    {
        $offset = null;

        foreach ($fixedCoordinates as $lightId => [$x, $y]) {
            [$first, $second] = $this->orient($positions[$lightId], $orientation);
            $offset ??= [$x - $first, $y - $second];

            if ($first + $offset[0] !== $x || $second + $offset[1] !== $y) {
                return null;
            }
        }

        return $offset;
    }

    /**
     * Rotates or flips a [row, column] position with the given orientation.
     *
     * @param array{int, int} $position
     * @param array{bool, int, int} $orientation One of self::ORIENTATIONS
     *
     * @return array{int, int}
     */
    private function orient(array $position, array $orientation): array
    {
        [$swap, $firstSign, $secondSign] = $orientation;
        [$first, $second] = $swap ? [$position[1], $position[0]] : $position;

        return [$first * $firstSign, $second * $secondSign];
    }
}
