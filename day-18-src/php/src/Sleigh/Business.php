<?php

namespace Sleigh;

use RuntimeException;
use Sleigh\Dependencies\Factory;
use Sleigh\Dependencies\Inventory;
use Sleigh\Dependencies\WishList;
use Sleigh\Models\Child;
use Sleigh\Models\Sleigh;

class Business
{
    private Factory $factory;
    private Inventory $inventory;
    private WishList $wishList;

    public function __construct(Factory $factory, Inventory $inventory, WishList $wishList)
    {
        $this->factory = $factory;
        $this->inventory = $inventory;
        $this->wishList = $wishList;
    }

    public function loadGiftsInSleigh(Child ...$children): Sleigh {
        $sleigh = new Sleigh();

        foreach ($children as $child) {
            $gift = $this->wishList->identifyGift($child);
            if (!$gift) {
                throw new RuntimeException("Missing gift: Child wasn't nice this year!");
            }

            $manufacturedGift = $this->factory->findManufacturedGift($gift);
            if (!$manufacturedGift) {
                throw new RuntimeException("Missing gift: Gift wasn't manufactured!");
            }

            $finalGift = $this->inventory->pickUpGift($manufacturedGift->getBarCode());
            if (!$finalGift) {
                throw new RuntimeException("Missing gift: The gift has probably been misplaced by the elves!");
            }

            $sleigh->set($child, "Gift: {$finalGift->getName()} has been loaded!");
        }

        return $sleigh;
    }
}