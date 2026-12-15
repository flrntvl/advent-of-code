<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day01;

use AdventOfCode\Year2026\Day01\Solution;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Day 1: Dusty Shed
 *
 * @see https://adventofcode.com/2026/day/1
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends TestCase
{
    private static function loadFile(string $filename): string
    {
        $content = file_get_contents(__DIR__ . '/../../src/Day01/' . $filename);

        if ($content === false) {
            throw new \RuntimeException("Cannot read $filename");
        }

        return $content;
    }

    public function testPart1WithExample(): void
    {
        self::assertSame(186276, new Solution()->part1(self::loadFile('example.txt')));
    }

    public function testPart2WithExample(): void
    {
        self::assertSame(193050, new Solution()->part2(self::loadFile('example.txt')));
    }

    public function testPart1WithInput(): void
    {
        self::assertSame(183804900, new Solution()->part1(self::loadFile('input.txt')));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(205555632, new Solution()->part2(self::loadFile('input.txt')));
    }
}
