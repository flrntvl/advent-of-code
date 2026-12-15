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
     * @return iterable<string, array{int}> Case name => [zero-based example index in the file]
     */
    public static function part1ExampleProgramProvider(): iterable
    {
        yield 'example program 1' => [0];
        yield 'example program 2' => [1];
        yield 'example program 3' => [2];
        yield 'example program 4' => [3];
    }

    #[DataProvider('part1ExampleProgramProvider')]
    public function testPart1WithExamplePrograms(int $index): void
    {
        $program = self::loadExample('example-part1.txt', $index);
        $expectedDistance = self::loadAnswerFrom('example-part1-answers.txt', $index);

        self::assertSame($expectedDistance, new Solution()->part1($program));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(self::loadAnswer(1), new Solution()->part1(self::loadFile('input.txt')));
    }

    /**
     * @return iterable<string, array{int}> Case name => [zero-based example index in the file]
     */
    public static function part2ExampleProgramProvider(): iterable
    {
        yield 'example program 1' => [0];
        yield 'example program 2' => [1];
        yield 'example program 3' => [2];
        yield 'example program 4' => [3];
    }

    #[DataProvider('part2ExampleProgramProvider')]
    public function testPart2WithExamplePrograms(int $index): void
    {
        $program = self::loadExample('example-part2.txt', $index);
        $expectedDistance = self::loadAnswerFrom('example-part2-answers.txt', $index);

        self::assertSame($expectedDistance, new Solution()->part2($program));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
