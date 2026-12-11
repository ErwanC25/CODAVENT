package rover;

public final class Rover {
    public int x = 0;
    public int y = 0;
    public String direction = "N";

    public Result execute(String commands) {
        String lastResult = null;

        for (char command : commands.toCharArray()) {
            if (command == 'L') lastResult = turnLeft();
            if (command == 'R') lastResult = turnRight();
            if (command == 'M') lastResult = moveForward();
            if (command == 'B') lastResult = moveBackward();
            if (command == 'S') lastResult = scan();
            if (command == 'T') lastResult = teleport();
        }

        return new Result(getPosition(), direction, lastResult);
    }

    public String turnLeft() {
        String[] order = { "N", "W", "S", "E" };
        direction = order[(indexOf(order, direction) + 1) % 4];
        return scan();
    }

    public String turnRight() {
        String[] order = { "N", "E", "S", "W" };
        direction = order[(indexOf(order, direction) + 1) % 4];
        return scan();
    }

    public String moveForward() {
        if (direction.equals("N")) y++;
        if (direction.equals("S")) y--;
        if (direction.equals("E")) x++;
        if (direction.equals("W")) x--;
        return scan();
    }

    public String moveBackward() {
        if (direction.equals("N")) y--;
        if (direction.equals("S")) y++;
        if (direction.equals("E")) x--;
        if (direction.equals("W")) x++;
        return scan();
    }

    public String scan() {
        if ((x + y) % 4 != 0) {
            return "DANGER";
        } else {
            return "SAFE";
        }
    }

    public String teleport() {
        x = 0;
        y = 0;
        return scan();
    }

    public Position getPosition() {
        if (!(x == 0 && y == 0) && (x + y) % 4 == 0) {
            x++;
        }
        return new Position(x, y);
    }

    private int indexOf(String[] array, String value) {
        for (int i = 0; i < array.length; i++) {
            if (array[i].equals(value)) {
                return i;
            }
        }
        return -1;
    }
}
