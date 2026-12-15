<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day02;

use AdventOfCode\Year2026\Day02\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Day 2: Fulminating Farmland
 *
 * @see https://adventofcode.com/2026/day/2
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day02';
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function part1ExampleProgramProvider(): iterable
    {
        yield 'obbvb' => ['obbvb', 16];
        yield 'roygbv' => ['roygbv', 11];
        yield 'vbgyor' => ['vbgyor', 30];
        yield 'vvvvvv' => ['vvvvvv', 35];
    }

    #[DataProvider('part1ExampleProgramProvider')]
    public function testPart1WithExamplePrograms(string $program, int $expectedDistance): void
    {
        self::assertSame($expectedDistance, new Solution()->part1($program));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(3960, new Solution()->part1(self::loadFile('input.txt')));
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function part2ExampleProgramProvider(): iterable
    {
        yield 'rybryb' => ['rybryb', 32];
        yield 'vrvbvg' => ['vrvbvg', 33];
        yield 'groovyyoyo' => ['groovyyoyo', 55];
        yield 'roygbvroygbvroygbv' => ['roygbvroygbvroygbv', 103];
    }

    #[DataProvider('part2ExampleProgramProvider')]
    public function testPart2WithExamplePrograms(string $program, int $expectedDistance): void
    {
        self::assertSame($expectedDistance, new Solution()->part2($program));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(6445, new Solution()->part2(self::loadFile('input.txt')));
    }
}
