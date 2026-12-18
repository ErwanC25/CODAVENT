package sleigh;

import sleigh.dependencies.Factory;
import sleigh.dependencies.Inventory;
import sleigh.dependencies.WishList;
import sleigh.models.Child;
import sleigh.models.Gift;
import sleigh.models.ManufacturedGift;
import sleigh.models.Sleigh;

public class Business {
    private final Factory factory;
    private final Inventory inventory;
    private final WishList wishList;

    public Business(Factory factory, Inventory inventory, WishList wishList) {
        this.factory = factory;
        this.inventory = inventory;
        this.wishList = wishList;
    }

    public Sleigh loadGiftsInSleigh(Child... children) {
        Sleigh sleigh = new Sleigh();

        for (Child child : children) {
            Gift gift = wishList.identifyGift(child);
            if (gift == null) {
                throw new RuntimeException("Missing gift: Child wasn't nice this year!");
            }

            ManufacturedGift manufacturedGift = factory.findManufacturedGift(gift);
            if (manufacturedGift == null) {
                throw new RuntimeException("Missing gift: Gift wasn't manufactured!");
            }

            Gift finalGift = inventory.pickUpGift(manufacturedGift.barCode());
            if (finalGift == null) {
                throw new RuntimeException("Missing gift: The gift has probably been misplaced by the elves!");
            }

            sleigh.put(child, "Gift: " + finalGift.name() + " has been loaded!");
        }

        return sleigh;
    }
}