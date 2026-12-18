<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests\Day04;

use AdventOfCode\Year2026\Day04\Solution;
use AdventOfCode\Year2026\Tests\PuzzleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Day 4: Perilous Pier
 *
 * @see https://adventofcode.com/2026/day/4
 */
#[CoversClass(Solution::class)]
final class SolutionTest extends PuzzleTestCase
{
    protected static function day(): string
    {
        return 'Day04';
    }

    /**
     * @return iterable<string, array{int}> Case name => [zero-based example index in the file]
     */
    public static function part1ExampleBarcodeProvider(): iterable
    {
        yield 'fully readable barcode' => [0];
        yield 'one unreadable color' => [1];
        yield 'unreadable colors between known ones' => [2];
        yield 'unreadable colors around known ones' => [3];
        yield 'single known color' => [4];
        yield 'fully unreadable barcode' => [5];
    }

    #[DataProvider('part1ExampleBarcodeProvider')]
    public function testPart1WithExampleBarcodes(int $index): void
    {
        $barcode = self::loadExample('example-part1.txt', $index);
        $expectedInstructions = self::loadAnswerFrom('example-part1-answers.txt', $index);

        self::assertSame($expectedInstructions, new Solution()->part1($barcode));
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
        self::assertSame(self::loadAnswerFrom('example-part2-answers.txt', 0), new Solution()->part2(self::loadFile('example-part2.txt')));
    }

    public function testPart2WithInput(): void
    {
        self::assertSame(self::loadAnswer(2), new Solution()->part2(self::loadFile('input.txt')));
    }
}
