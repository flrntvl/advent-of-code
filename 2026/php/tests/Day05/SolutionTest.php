<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day05;

use AdventOfCode\Year2026\Day05\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Day 5: Rhythmic Factory
 *
 * @see https://adventofcode.com/2026/day/5
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day05';
    }

    public function testPart1WithExample(): void
    {
        self::assertSame(self::loadAnswerFrom('example-answers.txt', 0), new Solution()->part1(self::loadFile('example.txt')));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(self::loadAnswer(1), new Solution()->part1(self::loadFile('input.txt')));
    }

    public function testPart2WithExample(): void
    {
        self::assertSame(self::loadAnswerFrom('example-answers.txt', 1), new Solution()->part2(self::loadFile('example.txt')));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
