<?php

namespace Sleigh\Dependencies;


use Sleigh\Models\Child;
use Sleigh\Models\Gift;

final class WishList {
    private array $data = [];

    public function set(Child $child, Gift $gift): void {
        $this->data[spl_object_id($child)] = $gift;
    }

    public function identifyGift(Child $child): ?Gift {
        return $this->data[spl_object_id($child)] ?? null;
    }
}