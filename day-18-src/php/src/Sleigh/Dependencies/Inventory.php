<?php

namespace Sleigh\Dependencies;

use Sleigh\Models\Gift;

final class Inventory {
    private array $data = [];

    public function set(string $barCode, Gift $gift): void {
        $this->data[$barCode] = $gift;
    }

    public function pickUpGift(string $barCode): ?Gift {
        return $this->data[$barCode] ?? null;
    }
}