<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Tests;

use AdventOfCode\Year2026\Input;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Input::class)]
final class InputTest extends TestCase
{
    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function linesProvider(): iterable
    {
        yield 'single line' => ['abc', ['abc']];
        yield 'unix line endings' => ["abc\ndef", ['abc', 'def']];
        yield 'windows line endings' => ["abc\r\ndef", ['abc', 'def']];
        yield 'trailing line ending' => ["abc\ndef\n", ['abc', 'def']];
        yield 'leading and trailing blank lines' => ["\n\nabc\ndef\n\n", ['abc', 'def']];
    }

    /**
     * @param list<string> $expectedLines
     */
    #[DataProvider('linesProvider')]
    public function testLines(string $input, array $expectedLines): void
    {
        self::assertSame($expectedLines, Input::lines($input));
    }
}
