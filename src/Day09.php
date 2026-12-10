<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day09
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInputAsGridOfCharacters();
        $answer = 0;
        $loop = 0;

        while (true) {
            $count = 0;
            $loop++;
            foreach ($content as $x => $row) {
                foreach ($row as $y => $cell) {
                    if ($content[$x][$y] !== '.') {
                        continue;
                    }

                    $neighbours = $this->neighbours($content, $x, $y);
                    $solution = match (true) {
                        $this->meetsCriteria([['#',  'L'], null, null, ['#', '7', 'J']], $neighbours) => 'F',
                        $this->meetsCriteria(['#', '#', null, null], $neighbours) => '7',
                        $this->meetsCriteria([null, '#', '#', null], $neighbours) => 'J',
                        $this->meetsCriteria([null, null, ['#', '7', 'F'], ['#', '7', 'J']], $neighbours) => 'L',
                        $this->meetsCriteria([['F', '7'], null, ['L', 'J'], null], $neighbours) => '|',
                        $this->meetsCriteria([null, ['7', 'J', '-'], null, ['F', 'L', '-']], $neighbours) => '-',

                        $this->meetsCriteria([['L', 'J', '#'], ['F', 'L', '#'], null, null], $neighbours) => '7',
                        $this->meetsCriteria([null, ['F', 'L', '#'], ['7', 'F', '#'], null], $neighbours) => 'J',
                        $this->meetsCriteria([null, null, ['F', '7', '#'], ['7', 'J', '#']], $neighbours) => 'L',
                        $this->meetsCriteria([['L', 'J', '#'], null, null, ['J', '7', '#']], $neighbours) => 'F',

                        $this->meetsCriteria([['7', 'F', '.', '|'], '#', ['J', 'L', '|'], ['J', '7', '#', '|']], $neighbours) => '|',
                        $this->meetsCriteria([['#', 'L', 'J'], '.', ['#', 'F', '7'], 'L'], $neighbours) => '-',

                        $this->meetsCriteria([['J', 'L', '#', '-'], null, ['#', 'F', '7', '-'], null], $neighbours) => '-',
                        $this->meetsCriteria([null, ['F', 'L', '#', '|'], null, ['J', '7', '#', '|']], $neighbours) => '|',

                        $this->meetsCriteria([['|', '7', 'F'], null, null, ['F', 'L', '-']], $neighbours) => 'J',
                        $this->meetsCriteria([['|', '7', 'F'], ['7', 'J', '-'], null, null], $neighbours) => 'L',
                        $this->meetsCriteria([null, null, ['|', 'L', 'J'], ['-', 'L', 'F']], $neighbours) => '7',
                        $this->meetsCriteria([null, ['-', '7', 'J'], ['|', 'L', 'J'], null], $neighbours) => 'F',

                        $this->meetsCriteria([['F', '7', '|', '.'], null, ['-', '#', '7', 'F'], ['|', '#', '7', 'J']], $neighbours) => 'L',
                        $this->meetsCriteria([['.', 'F', '7', '|'], ['|', '#', 'L', 'F'], ['-', 'F', '7', '#'], null], $neighbours) => 'J',
                        $this->meetsCriteria([['-', 'J', 'L', '#'], ['|', 'F', 'L', '#'], null, ['-', 'L', 'F', '.']], $neighbours) => '7',
                        $this->meetsCriteria([['-', '#', 'L', 'J'], ['-', 'J', '.', '7'], null, ['|', '#', '7', 'J']], $neighbours) => 'F',

                        $this->meetsCriteria([['|', 'F', '7'], null, ['|', 'L', 'J'], null], $neighbours) => '|',
                        $this->meetsCriteria([null, ['-', '7', 'J'], null, ['-', 'F', 'L'],], $neighbours) => '-',

                        default => '.',
                    };

                    if ($solution !== '.') {
                        $count++;
                    }

                    $content[$x][$y] = $solution;
                }
            }

            printf("%s\n\n", implode("\n", array_map(fn($row) => implode($row), $content)));

            if ($count === 0) {
                break;
            }
        }
        echo "Loop: $loop\n";

        foreach ($content as $x => $row) {
            foreach ($row as $y => $cell) {
                $factor = $this->factor($x, $y);
                $answer += $factor * match ($cell) {
                        '|' => 2,
                        '-' => 3,
                        'F' => 5,
                        '7' => 7,
                        'L' => 11,
                        'J' => 13,
                        '#',
                        '.' => 0,
                    };
                echo match ($cell) {
                    '|' => '║',
                    '-' => '═',
                    'F' => '╔',
                    '7' => '╗',
                    'L' => '╚',
                    'J' => '╝',
                    default => $cell,
                };
            }
            echo "\n";
        }
        echo "\n";

        // 4929918551 too low
        return (string) $answer;
    }

    public function partTwo(): string
    {
        $content = $this->readInput();
        $answer = 0;

        return (string) $answer;
    }

    private function neighbours(array $grid, int $x, int $y): array
    {
        return [
            $grid[$x - 1][$y] ?? '#',
            $grid[$x][$y + 1] ?? '#',
            $grid[$x + 1][$y] ?? '#',
            $grid[$x][$y -1] ?? '#',
        ];
    }

    private function meetsCriteria(array $criteria, array $neighbours): bool
    {
        foreach ($criteria as $index => $c) {
            if (is_null($c)) {
                continue;
            }
            if (is_string($c) && $neighbours[$index] !== $c) {
                return false;
            }

            if (is_array($c) && !in_array($neighbours[$index], $c, true)) {
                return false;
            }
        }

        return true;
    }

    public function factor(int $x, int $y): int
    {
        return $x + 1 + ($y * 1000);
    }
}