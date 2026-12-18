<?php

namespace Sleigh\Models;

final class Sleigh {
    private array $items = [];

    public function set(Child $child, string $message): void {
        $this->items[spl_object_id($child)] = $message;
    }

    public function get(Child $child): ?string {
        return $this->items[spl_object_id($child)] ?? null;
    }
}