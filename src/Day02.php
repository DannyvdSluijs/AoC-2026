<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day02
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInputAsCharacters();
        $answer = 0;
        $currentWaypoint = 'r';

        foreach ($content as $nextWaypoint) {
            $answer += match ($currentWaypoint) {
                'r' => match ($nextWaypoint) {
                    'o' => 1,
                    'y' => 2,
                    'g' => 3,
                    'b' => 4,
                    'v' => 5,
                    'r' => 6,
                },
                'o' => match ($nextWaypoint) {
                    'o' => 6,
                    'y' => 1,
                    'g' => 2,
                    'b' => 3,
                    'v' => 4,
                    'r' => 5,
                },
                'y' => match ($nextWaypoint) {
                    'o' => 5,
                    'y' => 6,
                    'g' => 1,
                    'b' => 2,
                    'v' => 3,
                    'r' => 4,
                },
                'g' => match ($nextWaypoint) {
                    'o' => 4,
                    'y' => 5,
                    'g' => 6,
                    'b' => 1,
                    'v' => 2,
                    'r' => 3,
                },
                'b' => match ($nextWaypoint) {
                    'o' => 3,
                    'y' => 4,
                    'g' => 5,
                    'b' => 6,
                    'v' => 1,
                    'r' => 2,
                },
                'v' => match ($nextWaypoint) {
                    'o' => 2,
                    'y' => 3,
                    'g' => 4,
                    'b' => 5,
                    'v' => 6,
                    'r' => 1,
                }
            };

            $currentWaypoint = $nextWaypoint;
        }

        return (string) $answer;
    }

    public function partTwo(): string
    {
        $content = $this->readInputAsCharacters();
        $result = array_count_values($content);

        $rearranged = [];
        foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $key) {
            array_push($rearranged, ...array_fill(0, $result[$key] ?? 0, $key));
        }

        $answer = 0;
        $currentWaypoint = 'r';

        foreach ($rearranged as $nextWaypoint) {
            $answer += match ($currentWaypoint) {
                'r' => match ($nextWaypoint) {
                    'o' => 1,
                    'y' => 2,
                    'g' => 3,
                    'b' => 4,
                    'v' => 5,
                    'r' => 6,
                },
                'o' => match ($nextWaypoint) {
                    'o' => 6,
                    'y' => 1,
                    'g' => 2,
                    'b' => 3,
                    'v' => 4,
                    'r' => 5,
                },
                'y' => match ($nextWaypoint) {
                    'o' => 5,
                    'y' => 6,
                    'g' => 1,
                    'b' => 2,
                    'v' => 3,
                    'r' => 4,
                },
                'g' => match ($nextWaypoint) {
                    'o' => 4,
                    'y' => 5,
                    'g' => 6,
                    'b' => 1,
                    'v' => 2,
                    'r' => 3,
                },
                'b' => match ($nextWaypoint) {
                    'o' => 3,
                    'y' => 4,
                    'g' => 5,
                    'b' => 6,
                    'v' => 1,
                    'r' => 2,
                },
                'v' => match ($nextWaypoint) {
                    'o' => 2,
                    'y' => 3,
                    'g' => 4,
                    'b' => 5,
                    'v' => 6,
                    'r' => 1,
                }
            };

            $currentWaypoint = $nextWaypoint;
        }

        return (string) $answer;
    }
}