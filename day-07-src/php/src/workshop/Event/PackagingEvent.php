<?php

namespace Workshop\Event;

use DateTimeImmutable;
use Workshop\TimeFormatter;

final class PackagingEvent implements WorkshopEvent
{
    public function __construct(
        private readonly DateTimeImmutable $timestamp,
        private readonly string            $elf,
        private readonly int               $quantity,
        private readonly string $toy
    ) {}

    public function timestamp(): DateTimeImmutable
    {
        return $this->timestamp;
    }

    public function elf(): string
    {
        return $this->elf;
    }

    public function __toString(): string
    {
        return '[' . TimeFormatter::format($this->timestamp) . '] '
            . $this->elf . ' a emballé '
            . $this->quantity . ' ' . $this->toy;
    }
}
