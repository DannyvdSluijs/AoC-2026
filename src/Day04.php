<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day04
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInputAsGridOfCharacters();
        $minInstructions = array_map($this->minimumInstructions(...), $content);

        $answer = array_sum($minInstructions);

        return (string) $answer;
    }

    public function partTwo(): string
    {
        $content = $this->readInputAsGridOfCharacters();
        $content = array_merge(...$content);
        $minInstructions = array_map($this->minimumInstructions(...), [$content]);

        $answer = array_sum($minInstructions);

        return (string) $answer;
    }

    private function minimumInstructions(array $row): int
    {
        $result = array_count_values($row);
        $unique = count($result);
        $length = count($row);

        // Shortest case: Only one color and questions marks
        if ($unique === 1 || ($unique === 2 && array_key_exists('?', $result))) {
            return 1;
        }

        for ($l = 2; $l <= $length; $l++) {
            $chunks = array_chunk($row, $l);
            if (! $this->chunksAreEqual($chunks, $l)) {
                continue;
            }

            return $l;
        }

        throw new \Exception('Unable to find answer for ' . implode($row));
    }

    private function chunksAreEqual(array $chunks, int $chunkLength): bool
    {
        for ($i = 0; $i < $chunkLength; $i++) {
            $col = array_column($chunks, $i);
            $result = array_count_values($col);
            $unique = count($result);

            if ($unique === 1) {
                continue;
            }
            if ($unique > 2) {
                return false;
            }

            if ($unique === 2 && !array_key_exists('?', $result)) {
                return false;
            }
        }
        return true;
    }
}