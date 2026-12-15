<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day01;

use AdventOfCode\Year2026\Day01\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Day 1: Dusty Shed
 *
 * @see https://adventofcode.com/2026/day/1
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day01';
    }

    public function testPart1WithExample(): void
    {
        self::assertSame(self::loadAnswerFrom('example-answers.txt', 0), new Solution()->part1(self::loadFile('example.txt')));
    }

    public function testPart2WithExample(): void
    {
        self::assertSame(self::loadAnswerFrom('example-answers.txt', 1), new Solution()->part2(self::loadFile('example.txt')));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(self::loadAnswer(1), new Solution()->part1(self::loadFile('input.txt')));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
