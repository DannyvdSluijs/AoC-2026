<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day11
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInputAsGridOfWords();
        $answer = 2026;

        foreach ($content as $line) {
            if (($line[5] ?? '') === 'if') {
                $leftCondition = ($line[6] ?? '') === 'acc' ? $answer : (int) ($line[6] ?? '');
                $rightCondition = ($line[8] ?? '') === 'acc' ? $answer : (int) ($line[8] ?? '');
                $result = match($line[7]) {
                    '>' => $leftCondition > $rightCondition,
                    '<' => $leftCondition < $rightCondition,
                };

                if ($result === false) {
                    continue;
                }
            }

            $left = ($line[2] ?? '') === 'acc' ? $answer : (int) ($line[2] ?? '');
            $right = ($line[4] ?? '') === 'acc' ? $answer : (int) ($line[4] ?? '');
            $answer = match($line[3]) {
                '+' => $left + $right,
                '-' => $left - $right,
            };
        }

        return (string) $answer;
    }

    public function partTwo(): string
    {
        $content = $this->readInputAsGridOfWords();
        $answer = 2026;

        foreach ($content as $line) {
            if (($line[5] ?? '') === 'if') {
                $leftCondition = ($line[6] ?? '') === 'acc' ? $answer : (int) ($line[6] ?? '');
                $rightCondition = ($line[8] ?? '') === 'acc' ? $answer : (int) ($line[8] ?? '');
                $result = match($line[7]) {
                    '>' => $leftCondition > $rightCondition,
                    '<' => $leftCondition < $rightCondition,
                };

                if ($result === false) {
                    continue;
                }
            }

            $left = ($line[2] ?? '') === 'acc' ? $answer : (int) ($line[2] ?? '');
            $right = ($line[4] ?? '') === 'acc' ? $answer : (int) ($line[4] ?? '');
            $answer = match($line[3]) {
                '+' => $left + $right,
                '-' => $left - $right,
            };
        }

        return (string) $answer;
    }
}