<?php

namespace Sleigh\Dependencies;

use Sleigh\Models\Gift;
use Sleigh\Models\ManufacturedGift;

final class Factory {
    private array $data = [];

    public function set(Gift $gift, ManufacturedGift $manufacturedGift): void {
        $this->data[spl_object_id($gift)] = $manufacturedGift;
    }

    public function findManufacturedGift(Gift $gift): ?ManufacturedGift {
        return $this->data[spl_object_id($gift)] ?? null;
    }
}