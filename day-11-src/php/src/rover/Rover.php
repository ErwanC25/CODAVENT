<?php

namespace Rover;

class Rover
{
    public int $x = 0;
    public int $y = 0;
    public string $direction = "N";

    public function execute(string $commands): array
    {
        $lastResult = null;

        foreach (str_split($commands) as $command) {
            switch ($command) {
                case "L":
                    $this->turnLeft();
                    break;
                case "R":
                    $this->turnRight();
                    break;
                case "M":
                    $this->moveForward();
                    break;
                case "B":
                    $this->moveBackward();
                    break;
                case "S":
                    break;
                case "T":
                    $this->teleport();
                    break;
                default:
                    continue 2;
            }
            $lastResult = $this->scan($this->x, $this->y);
        }

        return [
            "position" => $this->getPosition(),
            "direction" => $this->direction,
            "lastScan" => $lastResult,
        ];
    }

    public function turnLeft(): void
    {
        $order = ["N", "W", "S", "E"];
        $this->direction = $order[(array_search($this->direction, $order) + 1) % 4];
    }

    public function turnRight(): void
    {
        $order = ["N", "E", "S", "W"];
        $this->direction = $order[(array_search($this->direction, $order) + 1) % 4];
    }

    public function moveForward(): void
    {
        if ($this->direction === "N") $this->y++;
        if ($this->direction === "S") $this->y--;
        if ($this->direction === "E") $this->x++;
        if ($this->direction === "W") $this->x--;
    }

    public function moveBackward(): void
    {
        if ($this->direction === "N") $this->y--;
        if ($this->direction === "S") $this->y++;
        if ($this->direction === "E") $this->x--;
        if ($this->direction === "W") $this->x++;
    }

    public function scan(int $x, int $y): string
    {
        return ($x + $y) % 4 !== 0 ? "DANGER" : "SAFE";
    }

    public function teleport(): void
    {
        $this->x = 0;
        $this->y = 0;
    }

    public function getPosition(): array
    {
        return [
            "x" => $this->x,
            "y" => $this->y,
        ];
    }
}
