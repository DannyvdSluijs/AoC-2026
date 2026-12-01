<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day01
{
    use ContentReader;

    public function partOne(): string
    {
        $numbers = $this->readInputAsLinesOfIntegers();
        $numberCounts = array_count_values($numbers);
        // Sort with maintaining index
        arsort($numberCounts);

        $topThreeNumbers = array_slice(array_keys($numberCounts), 0, 3);

        return (string) array_product($topThreeNumbers);
    }

    public function partTwo(): string
    {
        $numbers = $this->readInputAsLinesOfIntegers();
        $numberCounts = array_count_values($numbers);
        // Sort with maintaining index
        asort($numberCounts);

        $bottomThreeNumbers = array_slice(array_keys($numberCounts), 0, 3);

        return (string) array_product($bottomThreeNumbers);
    }
}