<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day07
{
    use ContentReader;

    public function partOne(): string
    {
        $locations = $this->parseInput();

        $queue = ['SHOVEL'];
        while ($queue !== []) {
            $currentLocation = array_shift($queue);
            $current = $locations[$currentLocation];

            if (array_key_exists('coords', $current)) {
                // Coords already known, nothing to resolve.
                continue;
            }

            if (array_key_exists('relative', $current)) {
                $fromLocation = $current['relative']['from'];
                $from = $locations[$fromLocation];
                // From is unresolved unshift the queue
                if (!array_key_exists('coords', $from)) {
                    array_unshift($queue, $currentLocation);
                    array_unshift($queue, $fromLocation);
                    continue;
                }

                $locations[$currentLocation] = ['coords' => [
                    'x' => (int) $from['coords']['x'] + $current['relative']['x'],
                    'y' => (int) $from['coords']['y'] + $current['relative']['y'],
                ]];
            }

            if (array_key_exists('between', $current)) {
                $aLocation = $current['between']['a'];
                $a = $locations[$aLocation];
                $bLocation = $current['between']['b'];
                $b = $locations[$bLocation];
                if (!array_key_exists('coords', $a) || !array_key_exists('coords', $b)) {
                    array_unshift($queue, $currentLocation);
                    if (!array_key_exists('coords', $a)) {
                        array_unshift($queue, $aLocation);
                    }
                    if (!array_key_exists('coords', $b)) {
                        array_unshift($queue, $bLocation);
                    }
                    continue;
                }

                $xDiff = abs($a['coords']['x'] - $b['coords']['x']) / 2;
                $yDiff = abs($a['coords']['y'] - $b['coords']['y']) / 2;
                $xMin = min($a['coords']['x'],  $b['coords']['x']);
                $yMin = min($a['coords']['y'], $b['coords']['y']);

                $locations[$currentLocation] = ['coords' => [
                    'x' => $xMin + $xDiff,
                    'y' => $yMin + $yDiff,
                ]];

            }
        }

        return sprintf('%d,%d', $locations['SHOVEL']['coords']['x'], $locations['SHOVEL']['coords']['y']);
    }

    public function partTwo(): string
    {
        // BUG there are more than one relative points. Current data structure doesn't support multiple relative positions such as for KGRDT
        // Also the between can be resolved with either two of the three points available.
        $locations = $this->parseInput();
        $knowLocations = array_filter($locations, static fn($location) => array_key_exists('coords', $location));
        $unknownLocations = array_filter($locations, static fn($location) => ! array_key_exists('coords', $location));

        while ($unknownLocations !== []) {
            foreach ($unknownLocations as $unknownLocation => $unknown) {
                if (array_key_exists('between', $unknown)) {
                    $aLocation = $unknown['between']['a'];
                    $bLocation = $unknown['between']['b'];
                    $a = $knowLocations[$aLocation];
                    $b = $knowLocations[$bLocation];

                    if (is_null($a) || is_null($b)) {
                        continue;
                    }


                    $xDiff = abs($a['coords']['x'] - $b['coords']['x']) / 2;
                    $yDiff = abs($a['coords']['y'] - $b['coords']['y']) / 2;
                    $xMin = min($a['coords']['x'], $b['coords']['x']);
                    $yMin = min($a['coords']['y'], $b['coords']['y']);

                    $knowLocations[$unknownLocation] = ['coords' => [
                        'x' => $xMin + $xDiff,
                        'y' => $yMin + $yDiff,
                    ]];
                    unset($unknownLocations[$unknownLocation]);
                }

                if (array_key_exists('relative', $unknown)) {
                    $relativeLocation = $unknown['relative']['from'];
                    $relative = $knowLocations[$relativeLocation];

                    if (is_null($relative)) {
                        continue;
                    }

                    $knowLocations[$unknownLocation] = ['coords' => [
                        'x' => (int) $relative['coords']['x'] + $unknown['relative']['x'],
                        'y' => (int) $relative['coords']['y'] + $unknown['relative']['y'],
                    ]];
                }
            }
        }

        return '';
    }

    public function parseInput(): array
    {
        $content = $this->readInputAsLines();
        $locations = [];
        foreach ($content as $line) {
            if (str_contains($line, 'is between')) {
                [$location, , , $a, , $b] = explode(" ", $line);
                $locations[$location] = ['between' => ['a' => $a, 'b' => $b]];
                continue;
            }
            if (str_contains($line, "is at")) {
                [$location, , , $coords] = explode(" ", $line);
                [$x, $y] = explode(",", $coords);

                $locations[$location] = ['coords' => ['x' => (int)$x, 'y' => (int)$y]];
                continue;
            }

            [$location, , $offset, , $from] = explode(" ", $line);
            [$x, $y] = explode(",", $offset);
            $locations[$location] = ['relative' => ['x' => (int)$x, 'y' => (int)$y, 'from' => $from]];
        }
        return $locations;
    }
}