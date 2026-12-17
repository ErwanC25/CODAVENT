<?php

namespace Detector;

class MindFlayerDetector
{
    public function isMindFlayerSignal(?string $signal): bool
    {
        if ($signal === null || trim($signal) === '') {
            return false;
        }

        if (!str_starts_with($signal, "UD-")) {
            return false;
        }

        $payload = substr($signal, 3);

        if (strlen($payload) < 6) {
            return false;
        }

        $energy = 0;
        $hasAlpha = false;
        $hasDigit = false;

        for ($i = 0; $i < strlen($payload); $i++) {
            $c = $payload[$i];

            if (ctype_upper($c)) {
                $hasAlpha = true;
                $energy += (ord($c) - ord('A') + 1);
            } elseif (ctype_digit($c)) {
                $hasDigit = true;
                $energy += (ord($c) - ord('0'));
            } elseif ($c === '#') {
                $energy += 10;
            } elseif ($c === '!') {
                $energy -= 5;
            } else {
                return false;
            }

            if ($energy > 100) {
                return true;
            }

            if ($energy < 0) {
                return false;
            }
        }

        if ($hasAlpha && $hasDigit) {
            return $energy % 2 === 0;
        }

        if ($hasDigit) {
            return $energy > 21;
        }

        return false;
    }
}