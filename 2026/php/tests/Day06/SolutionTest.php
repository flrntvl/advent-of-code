<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day06;

use AdventOfCode\Year2026\Day06\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Day 6: Obscured Airfield
 *
 * @see https://adventofcode.com/2026/day/6
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day06';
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
        $coordinates = new Solution()->part2(self::loadFile('example.txt'), self::loadFile('example-part2-setup.txt'));

        self::assertSame(self::loadTextAnswerFrom('example-part2-answers.txt', 0), $coordinates);
    }

    public function testPart2WithInput(): void
    {
        $coordinates = new Solution()->part2(self::loadFile('input.txt'), self::loadFile('input-setup.txt'));

        self::assertSame(self::loadTextAnswer(2), $coordinates);
    }
}
