<?php

namespace Workshop;

use DateTimeImmutable;

final class TimeFormatter
{
    public static function format(DateTimeImmutable $date): string
    {
        return $date->format('H:i:s');
    }
}
