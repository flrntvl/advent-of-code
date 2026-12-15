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
     * @return iterable<string, array{int}> Case name => [zero-based example index in the file]
     */
    public static function part1ExampleMapProvider(): iterable
    {
        yield 'square at the map corners' => [0];
        yield 'square away from the map corners' => [1];
        yield 'smallest possible square' => [2];
        yield 'square among other trees' => [3];
        yield 'square inside another square' => [4];
        yield 'squares sharing a corner' => [5];
        yield 'overlapping squares' => [6];
        yield 'several smallest possible squares' => [7];
        yield 'small and large squares' => [8];
        yield 'full map' => [9];
    }

    #[DataProvider('part1ExampleMapProvider')]
    public function testPart1WithExampleMaps(int $index): void
    {
        $map = self::loadExample('example-part1.txt', $index);
        $expectedSquares = self::loadAnswerFrom('example-part1-answers.txt', $index);

        self::assertSame($expectedSquares, new Solution()->part1($map));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(self::loadAnswer(1), new Solution()->part1(self::loadFile('input.txt')));
    }

    /**
     * @return iterable<string, array{int}> Case name => [zero-based example index in the file]
     */
    public static function part2ExampleMapProvider(): iterable
    {
        yield 'grid-aligned square' => [0];
        yield 'rotated square' => [1];
        yield 'square rotated by 45 degrees' => [2];
        yield 'large rotated square' => [3];
        yield 'grid-aligned 3x3 pattern' => [4];
        yield 'rotated 3x3 pattern' => [5];
        yield 'squares among other trees' => [6];
        yield 'full map' => [7];
    }

    #[DataProvider('part2ExampleMapProvider')]
    public function testPart2WithExampleMaps(int $index): void
    {
        $map = self::loadExample('example-part2.txt', $index);
        $expectedSquares = self::loadAnswerFrom('example-part2-answers.txt', $index);

        self::assertSame($expectedSquares, new Solution()->part2($map));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
