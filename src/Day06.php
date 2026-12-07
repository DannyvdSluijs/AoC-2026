<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day06
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInputAsLines();
        $cables = [];

        foreach ($content as $line) {
            [$left, $right] = explode('-', $line);
            $left = explode(',', $left);
            $right = explode(',', $right);

            foreach ($left as $l) {
                foreach ($right as $r) {
                    $cables[] = [(int) $l, (int) $r];
                }
            }
        }

        $counts = $this->countCableConnections($cables);
        while (true) {
            $max = array_first($counts);
            $matches = array_filter($counts, function ($count) use ($max) { return $count === $max; });
            if (count($matches) === 1) {
                $answer = array_key_first($matches);
                break;
            }
            $reevaluate = array_filter($counts, static fn(int $c): bool => $c === $max);
            $cables = array_filter($cables, static fn(array $c): bool => array_key_exists($c[0], $reevaluate) && array_key_exists($c[1], $reevaluate));

            $counts = $this->countCableConnections($cables);
            if ($counts === []) {
                throw new \Exception('Unable to find a solution');
            }
        }

        return (string) $answer;
    }

    public function partTwo(): string
    {
        $content = $this->readInputAsLines();
        $cables = [];

        foreach ($content as $line) {
            [$left, $right] = explode('-', $line);
            $left = explode(',', $left);
            $right = explode(',', $right);

            foreach ($left as $l) {
                foreach ($right as $r) {
                    $cables[] = [(int) $l, (int) $r];
                }
            }
        }

        $lefts = array_column($cables, 0);
        $rights = array_column($cables, 1);
        $uniqueNumbers = array_unique(array_merge($lefts, $rights));

        $neighbours = array_map(fn (int $light) => $this->neighbours($light, $cables), array_combine($uniqueNumbers, $uniqueNumbers));
        ksort($neighbours);

        return "0";
    }

    private function countCableConnections(array $cables): array
    {
        $lefts = array_column($cables, 0);
        $rights = array_column($cables, 1);
        $uniqueNumbers = array_unique(array_merge($lefts, $rights));
        $leftCounts = array_count_values($lefts);
        $rightCounts = array_count_values($rights);
        $totalCounts = [];
        sort($uniqueNumbers);

        foreach ($uniqueNumbers as $number) {
            $totalCounts[$number] = ($leftCounts[$number] ?? 0) + ($rightCounts[$number] ?? 0);
        }
        arsort($totalCounts);

        return $totalCounts;
    }

    private function neighbours(int $light, array $cables): array
    {
        $cables = array_filter($cables, static fn(array $c): bool => $c[0] === $light || $c[1] === $light);

        return array_values(array_map(static fn($cable) => $cable[0] === $light ? $cable[1] : $cable[0], $cables));
    }
}