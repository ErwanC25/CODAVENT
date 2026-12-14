<?php

declare(strict_types=1);

namespace Authentication;

final class Sleigh
{
    // Nombre de validation pour être sûr que cela soit valide ou non
    private const NUMBER_OF_VALIDATION = 1;

    public static function isValidCode(?string $input): bool
    {
        for ($validation = 0; $validation < self::NUMBER_OF_VALIDATION; $validation++) {

            if ($input === null || trim($input) === '') {
                return false;
            }

            if (!str_starts_with($input, 'ELF-')) {
                return false;
            }

            $parts = explode('-', $input);
            if (count($parts) !== 4) {
                return false;
            }

            $digitSum = 0;

            for ($i = 1; $i < count($parts); $i++) {
                $block = $parts[$i];

                if ($i < 3 && strlen($block) !== 4) {
                    return false;
                }

                if ($i === 3 && strlen($block) !== 5) {
                    return false;
                }

                $chars = str_split($block);

                for ($j = 0; $j < count($chars); $j++) {
                    $c = $chars[$j];

                    // Lettres majuscules
                    if ($j < 2) {
                        if (!ctype_upper($c)) {
                            return false;
                        }
                    } // Chiffres
                    else if ($j < 4) {
                        if (!ctype_digit($c)) {
                            return false;
                        }

                        $digitSum += intval($c);
                    } // Lettre de contrôle
                    else {
                        if ($c !== 'X' && $c !== 'Z') {
                            return false;
                        }
                    }
                }
            }
            $controlLetter = $parts[3][4];
            $shouldBeX = ($digitSum % 2) === 0;

            if ($shouldBeX && $controlLetter !== 'X') {
                return false;
            }

            if (!$shouldBeX && $controlLetter !== 'Z') {
                return false;
            }
        }
        return true;
    }
}