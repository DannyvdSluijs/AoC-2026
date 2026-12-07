<?php

declare(strict_types=1);

namespace Dannyvdsluijs\AdventOfCode2026;

use Dannyvdsluijs\AdventOfCode2026\Concerns\ContentReader;

class Day05
{
    use ContentReader;

    public function partOne(): string
    {
        $content = $this->readInput();
        $blocks = explode(" ", $content);
        $blocks = array_combine($blocks, $blocks);
        $functions = array_map(static function ($block): callable {
            return match(true) {
                $block === '[oct]' => static fn(string $in): string => decoct((int) $in),
                $block === '[bksp]' => static fn(string $in): string => substr($in, 0, -1),
                str_starts_with($block, '[*') => static fn(string $in): string => (string) ((int) $in * (int) $block[2]),
                str_starts_with($block, '[/') => static fn(string $in): string => (string) intdiv((int) $in, (int) $block[2]),
                str_contains($block, '->') => static fn(string $in): string => str_replace($block[1], $block[4], $in),
                default => static fn(string $in): string => $in === '0' ? $block[1] : $in . $block[1],
            };
        }, $blocks);
        $functions['noop'] = static fn(string $in): string => $in;
        $answers = [];

        foreach ($functions as $first) {
            foreach ($functions as $second) {
                foreach ($functions as $third) {
                    $result = $third($second($first('0')));
                    $answers[(int) $result] = true;
                }
            }
        }

        $keys = array_keys($answers);
        sort($keys);

        return (string) array_sum($keys);
    }

    public function partTwo(): string
    {
        $content = $this->readInput();
        $blocks = explode(" ", $content);
        $blocks = array_combine($blocks, $blocks);
        $functions = array_map(static function ($block): callable {
            return match(true) {
                $block === '[oct]' => static function (string $in): string {
                    $result = (int) decoct((int)$in);
                    if ($result > 9999) {
                        return $in;
                    }
                    return (string) $result;
                },
                $block === '[bksp]' => static function (string $in): string {
                    $result = substr($in, 0, -1);
                    if ($result === '') {
                        return $in;
                    }
                    return $result;
                },
                str_starts_with($block, '[*') => static function (string $in) use ($block): string {
                    $result = ((int)$in * (int)$block[2]);
                    if ($result > 9999) {
                        return $in;
                    }
                    return (string) $result;
                },
                str_starts_with($block, '[/') => static fn(string $in): string => (string) intdiv((int) $in, (int) $block[2]),
                str_contains($block, '->') => static fn(string $in): string => str_replace($block[1], $block[4], $in),
                default => static function (string $in) use ($block): string {
                    $result = $in === '0' ? $block[1] : $in . $block[1];
                    if (strlen($result) > 4) {
                        return $in;
                    }
                    return $result;
                },
            };
        }, $blocks);
        $answers = ['0' => true];

        $keys = ['0'];
        while ($keys !== []) {
            $key = array_shift($keys);
            foreach ($functions as $function) {
                $result = $function($key);
                if (($answers[(int) $result] ?? false) !== true) {
                    $keys[] = $result;
                    $answers[$result] = true;
                }
            }
        }

        $keys = array_keys($answers);
        sort($keys);

        return (string) array_sum($keys);
    }
}