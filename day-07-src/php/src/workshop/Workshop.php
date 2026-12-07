<?php

namespace Workshop;

use DateTimeImmutable;
use Workshop\Event\AssemblyEvent;
use Workshop\Event\LoginEvent;
use Workshop\Event\LogoutEvent;
use Workshop\Event\PackagingEvent;
use Workshop\Event\RepairEvent;
use Workshop\Event\WorkshopEvent;

final class Workshop
{
    /** @var WorkshopEvent[] */
    private array $events = [];

    public function login(string $elf): void
    {
        $this->events[] = new LoginEvent(new DateTimeImmutable(), $elf);
    }

    /**
     * @throws \Exception
     */
    public function logout(string $elf): void
    {
        $this->events[] = new LogoutEvent(new DateTimeImmutable(), $elf);
    }

    public function assemble(string $elf, int $quantity, string $toy): void
    {
        $this->events[] = new AssemblyEvent(new DateTimeImmutable(), $elf, $quantity, $toy);
    }

    public function packageToys(string $elf, int $quantity, string $toy): void
    {
        $this->events[] = new PackagingEvent(new DateTimeImmutable(), $elf, $quantity, $toy);
    }

    public function repair(string $elf, string $object): void
    {
        $this->events[] = new RepairEvent(new DateTimeImmutable(), $elf, $object);
    }

    /** @return WorkshopEvent[] */
    public function events(): array
    {
        return $this->events;
    }
}
