<?php

declare(strict_types=1);

namespace AdventOfCode\Year2026\Day05;

/**
 * Day 5: Rhythmic Factory
 *
 * @see https://adventofcode.com/2026/day/5
 */
final class Solution
{
    private const string OCTAL = 'oct';
    private const string BACKSPACE = 'bksp';
    private const string MULTIPLY = '*';
    private const string DIVIDE = '/';
    private const string REPLACE = '->';

    private const int MAX_DISPLAYED_VALUE = 9999;

    public function part1(string $input): int
    {
        $buttons = $this->parseButtons($input);

        // Value => true, so that each reachable value is only kept once
        $reachable = [0 => true];

        foreach ($buttons as $first) {
            $afterFirst = $this->press(0, $first);
            $reachable[$afterFirst] = true;

            foreach ($buttons as $second) {
                $afterSecond = $this->press($afterFirst, $second);
                $reachable[$afterSecond] = true;

                foreach ($buttons as $third) {
                    $reachable[$this->press($afterSecond, $third)] = true;
                }
            }
        }

        return array_sum(array_keys($reachable));
    }

    public function part2(string $input): int
    {
        $buttons = $this->parseButtons($input);

        // Value => true, so that each reachable value is only kept once
        $reachable = [0 => true];

        // Values reached but whose buttons have not been tried yet
        $toExplore = [0];

        while ($toExplore !== []) {
            $value = array_pop($toExplore);

            foreach ($buttons as $button) {
                $next = $this->pressWithinScreenLimit($value, $button);

                if (!isset($reachable[$next])) {
                    $reachable[$next] = true;
                    $toExplore[] = $next;
                }
            }
        }

        return array_sum(array_keys($reachable));
    }

    /**
     * Extracts the button labels, e.g. "[9] [*9] [1->9]" => ['9', '*9', '1->9'].
     *
     * @return list<string>
     */
    private function parseButtons(string $input): array
    {
        preg_match_all('/\[([^\]]+)\]/', $input, $matches);

        return $matches[1];
    }

    /**
     * Returns the value displayed after pressing the button on the given value.
     */
    private function press(int $value, string $button): int
    {
        return match (true) {
            $button === self::OCTAL => (int) decoct($value),
            $button === self::BACKSPACE => intdiv($value, 10),
            str_starts_with($button, self::MULTIPLY) => $value * (int) substr($button, 1),
            str_starts_with($button, self::DIVIDE) => intdiv($value, (int) substr($button, 1)),
            str_contains($button, self::REPLACE) => $this->replaceDigits($value, $button),
            default => $this->appendDigits($value, $button),
        };
    }

    /**
     * Same as press(), but a button that would exceed four digits does nothing.
     */
    private function pressWithinScreenLimit(int $value, string $button): int
    {
        $next = $this->press($value, $button);

        return $next > self::MAX_DISPLAYED_VALUE ? $value : $next;
    }

    /**
     * Replaces every occurrence of A by B in the value, for a button "A->B".
     */
    private function replaceDigits(int $value, string $button): int
    {
        [$search, $replacement] = explode(self::REPLACE, $button, 2);

        return (int) str_replace($search, $replacement, (string) $value);
    }

    /**
     * Appends the digits to the value, or replaces it if it is 0.
     */
    private function appendDigits(int $value, string $digits): int
    {
        return $value === 0 ? (int) $digits : (int) ($value . $digits);
    }
}
