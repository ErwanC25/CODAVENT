<?php

namespace Workshop\Event;

use DateTimeImmutable;

interface WorkshopEvent
{
    public function timestamp(): DateTimeImmutable;

    public function elf(): string;

    public function __toString(): string;
}