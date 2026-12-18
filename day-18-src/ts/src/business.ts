import {Child, Sleigh} from './models';
import {Factory, Inventory, WishList} from "./dependencies";

export class Business {
    constructor(
        private factory: Factory,
        private inventory: Inventory,
        private wishList: WishList
    ) {
    }

    loadGiftsInSleigh(...children: Child[]): Sleigh {
        const sleigh = new Sleigh();

        children.forEach((child) => {
            const gift = this.wishList.identifyGift(child);
            if (!gift) {
                throw new Error("Missing gift: Child wasn't nice this year!");
            }

            const manufacturedGift = this.factory.findManufacturedGift(gift);
            if (!manufacturedGift) {
                throw new Error("Missing gift: Gift wasn't manufactured!");
            }

            const finalGift = this.inventory.pickUpGift(manufacturedGift.barCode);
            if (!finalGift) {
                throw new Error("Missing gift: The gift has probably been misplaced by the elves!");
            }

            sleigh.set(child, `Gift: ${finalGift.name} has been loaded!`);
        });

        return sleigh;
    }
}