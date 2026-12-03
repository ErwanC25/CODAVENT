<?php

declare(strict_types=1);

namespace Enfants;

final class A
{
    public static function B(?string $signs): bool
    {
        if ($signs === null || $signs === '') {
            return false;
        }

        $plusCount = 0;
        $minusCount = 0;

        for ($input = 0; $input < strlen($signs); $input++) {
            $currentSign = $signs[$input];
            if ($currentSign === '+') {
                $plusCount++;
            } elseif ($currentSign === '-') {
                $minusCount++;
            } else {
                return false;
            }
        }

        return $plusCount > $minusCount;
    }
}


