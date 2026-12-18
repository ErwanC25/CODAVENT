<?php

use Sleigh\Business;
use Sleigh\Dependencies\Factory;
use Sleigh\Dependencies\Inventory;
use Sleigh\Dependencies\WishList;
use Sleigh\Models\Child;
use Sleigh\Models\Gift;
use Sleigh\Models\ManufacturedGift;

beforeEach(function () {
    $this->factory = new Factory();
    $this->inventory = new Inventory();
    $this->wishList = new WishList();

    $this->john = new Child('John');
    $this->toy = new Gift('Toy');
    $this->manufacturedGift = new ManufacturedGift('123');
    $this->business = new Business($this->factory, $this->inventory, $this->wishList);
});

it('loads gift into sleigh', function () {
    $this->wishList->set($this->john, $this->toy);
    $this->factory->set($this->toy, $this->manufacturedGift);
    $this->inventory->set('123', $this->toy);

    $sleigh = $this->business->loadGiftsInSleigh($this->john);

    expect($sleigh->get($this->john))
        ->toBe('Gift: Toy has been loaded!');
});

it('throws if child not on wishlist', function () {
    $business = new Business($this->factory, $this->inventory, $this->wishList);

    $this->business->loadGiftsInSleigh($this->john);
})->throws(RuntimeException::class, "Missing gift: Child wasn't nice this year!");

it('throws if gift not manufactured', function () {
    $this->wishList->set($this->john, $this->toy);
    $this->business->loadGiftsInSleigh($this->john);
})->throws(RuntimeException::class, "Missing gift: Gift wasn't manufactured!");

it('throws if gift misplaced', function () {
    $this->wishList->set($this->john, $this->toy);
    $this->factory->set($this->toy, $this->manufacturedGift);
    $this->business->loadGiftsInSleigh($this->john);
})->throws(RuntimeException::class, "Missing gift: The gift has probably been misplaced by the elves!");
