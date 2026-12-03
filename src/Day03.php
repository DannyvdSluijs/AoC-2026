<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day03
{
    use ContentReader;

    public function partOne(): string
    {
        $grid = $this->readInputAsGridOfCharacters();
        $answer = 0;

        foreach ($grid as $rowIndex => $row) {
            foreach ($row as $columnIndex => $current) {
                if ($current !== '#') {
                    continue;
                }

                // Find index of any # to the right
                $dashEastOfCurrent = array_filter(
                    $row,
                    static fn (string $char, int $key): bool => $char === '#' && $key > $columnIndex,
                    ARRAY_FILTER_USE_BOTH
                );

                foreach ($dashEastOfCurrent as $i => $_) {
                    $offset = $i - $columnIndex;
                    if (($grid[$rowIndex + $offset][$columnIndex] ?? '.') !== '#') {
                        continue;
                    }
                    if (($grid[$rowIndex + $offset][$columnIndex + $offset] ?? '.') !== '#') {
                        continue;
                    }

                    $answer++;
                }
            }
        }

        return (string) $answer;
    }

    public function partTwo(): string
    {
        $grid = $this->readInputAsGridOfCharacters();
        $answer = 0;

        foreach ($grid as $rowIndex => $row) {
            foreach ($row as $columnIndex => $current) {
                if ($current !== '#') {
                    continue;
                }

                // Find index of any # to the right
                $dashEastOfCurrent = array_filter(
                    $row,
                    static fn (string $char, int $key): bool => $char === '#' && $key > $columnIndex,
                    ARRAY_FILTER_USE_BOTH
                );

                foreach ($dashEastOfCurrent as $i => $_) {
                    $offset = $i - $columnIndex;
                    if (($grid[$rowIndex + $offset][$columnIndex] ?? '.') !== '#') {
                        continue;
                    }
                    if (($grid[$rowIndex + $offset][$columnIndex + $offset] ?? '.') !== '#') {
                        continue;
                    }

                    $answer++;
                }

                // Twisted, each row below to the right, see if there is a # at the same offset to the left and ad the union of both
                foreach ($grid as $rowBelowIndex => $rowBelow) {
                    if ($rowBelowIndex <= $rowIndex) {
                        continue;
                    }

                    $dashEastOfCurrentOnRowBelow = array_filter(
                        $rowBelow,
                        static fn (string $char, int $key): bool => $char === '#' && $key > $columnIndex,
                        ARRAY_FILTER_USE_BOTH
                    );

                    // Does it have a dash on the grid with the same offsets?
                    foreach ($dashEastOfCurrentOnRowBelow as $dashEastOfCurrentOnRowBelowColumn => $_) {
                        $rowOffset = $rowBelowIndex - $rowIndex;
                        $columnOffset = $dashEastOfCurrentOnRowBelowColumn - $columnIndex;

                        if (($grid[$rowIndex + $columnOffset][$columnIndex - $rowOffset] ?? '.') !== '#') {
                            continue;
                        }

                        if (($grid[$rowIndex + $rowOffset][$columnIndex + $columnOffset] ?? '.') !== '#') {
                            continue;
                        }

                        if (
                            ($grid[$rowIndex + $columnOffset + $rowOffset][$columnIndex + ($columnOffset - $rowOffset)] ?? '.') !== '#'
                        ) {
                            continue;
                        }

                        $answer++;
                    }
                }
            }
        }

        return (string) $answer;
    }
}