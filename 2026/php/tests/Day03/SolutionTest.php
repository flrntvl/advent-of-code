<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day03;

use AdventOfCode\Year2026\Day03\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Day 3: Foggy Forest
 *
 * @see https://adventofcode.com/2026/day/3
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day03';
    }

    /**
     * @return iterable<string, array{int, int}> Case name => [zero-based example index in the file, expected number of squares]
     */
    public static function part1ExampleMapProvider(): iterable
    {
        yield 'one square, at the map corners' => [0, 1];
        yield 'one square, away from the map corners' => [1, 1];
        yield 'one square, smallest possible' => [2, 1];
        yield 'one square, among other trees' => [3, 1];
        yield 'two squares, one inside the other' => [4, 2];
        yield 'two squares, sharing a corner' => [5, 2];
        yield 'two squares, overlapping' => [6, 2];
        yield 'two squares, both smallest possible' => [7, 2];
        yield 'five squares, four small and one large' => [8, 5];
        yield 'thirty squares, full map' => [9, 30];
    }

    #[DataProvider('part1ExampleMapProvider')]
    public function testPart1WithExampleMaps(int $index, int $expectedSquares): void
    {
        $map = self::loadExample('example-part1.txt', $index);

        self::assertSame($expectedSquares, new Solution()->part1($map));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(self::loadAnswer(1), new Solution()->part1(self::loadFile('input.txt')));
    }

    /**
     * @return iterable<string, array{int, int}> Case name => [zero-based example index in the file, expected number of squares]
     */
    public static function part2ExampleMapProvider(): iterable
    {
        yield 'one square, grid-aligned' => [0, 1];
        yield 'one square, rotated' => [1, 1];
        yield 'one square, rotated by 45 degrees' => [2, 1];
        yield 'one square, large and rotated' => [3, 1];
        yield 'six squares, grid-aligned 3x3 pattern' => [4, 6];
        yield 'six squares, rotated 3x3 pattern' => [5, 6];
        yield 'five squares, among other trees' => [6, 5];
        yield 'one hundred ninety-six squares, full map' => [7, 196];
    }

    #[DataProvider('part2ExampleMapProvider')]
    public function testPart2WithExampleMaps(int $index, int $expectedSquares): void
    {
        $map = self::loadExample('example-part2.txt', $index);

        self::assertSame($expectedSquares, new Solution()->part2($map));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
