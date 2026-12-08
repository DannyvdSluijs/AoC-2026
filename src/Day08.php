<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day08
{
    use ContentReader;

    public function partOne(): string
    {
        [$seed, $start, $length] = $this->readInputAsLines();
        [, $seed] = explode(': ', $seed);
        [, $start] = explode(': ', $start);
        [, $length] = explode(': ', $length);

        $x = 0;

        while (true) {
            $seed .= strrev(substr($seed, $x, $x + 1));
            if (strlen($seed) > (int) $start + (int) $length) {
                break;
            }
            $x++;
        }

        return substr($seed, (int) $start - 1, (int) $length);
    }

    public function partTwo(): string
    {
    }
}