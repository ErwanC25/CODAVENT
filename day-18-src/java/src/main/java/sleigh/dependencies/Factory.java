package sleigh.dependencies;

import sleigh.models.Gift;
import sleigh.models.ManufacturedGift;

import java.util.HashMap;

public class Factory extends HashMap<Gift, ManufacturedGift> {
    public ManufacturedGift findManufacturedGift(Gift gift) {
        return this.getOrDefault(gift, null);
    }
}