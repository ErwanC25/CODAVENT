package sleigh.dependencies;

import sleigh.models.Child;
import sleigh.models.Gift;

import java.util.HashMap;

public class WishList extends HashMap<Child, Gift> {
    public Gift identifyGift(Child child) {
        return this.getOrDefault(child, null);
    }
}