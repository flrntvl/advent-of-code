<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day04;

use AdventOfCode\Year2026\Input;

/**
 * Day 4: Perilous Pier
 *
 * @see https://adventofcode.com/2026/day/4
 */
final class Solution
{
    private const UNKNOWN = '?';

    public function part1(string $input): int
    {
        $total = 0;

        foreach ($this->parseBarcodes($input) as $barcode) {
            $total += $this->shortestInstructionLength($barcode);
        }

        return $total;
    }

    public function part2(string $input): int
    {
        $total = 0;

        $barcodes = implode('', $this->parseBarcodes($input));

        return $this->shortestInstructionLength($barcodes);

    }

    /**
     * @return list<string>
     */
    private function parseBarcodes(string $input): array
    {
        return Input::lines($input);
    }

    private function shortestInstructionLength(string $barcode): int
    {
        $barcodeLength = strlen($barcode);

        for ($instructionLength = 1; $instructionLength <= $barcodeLength; $instructionLength++) {
            if ($this->canBePrintedWith($barcode, $instructionLength)) {
                return $instructionLength;
            }
        }

        return $barcodeLength;
    }

    /**
     * Checks that, for each instruction, every position it prints has the same known color ('?' acts as a wildcard).
     */
    private function canBePrintedWith(string $barcode, int $instructionLength): bool
    {
        $barcodeLength = strlen($barcode);

        for ($instruction = 0; $instruction < $instructionLength; $instruction++) {
            $expectedColor = null;

            for ($position = $instruction; $position < $barcodeLength; $position += $instructionLength) {
                $color = $barcode[$position];

                if ($color === self::UNKNOWN) {
                    continue;
                }

                if ($expectedColor === null) {
                    $expectedColor = $color;
                } elseif ($color !== $expectedColor) {
                    return false;
                }
            }
        }

        return true;
    }
}
