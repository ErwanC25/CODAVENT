package detector;

public final class MindFlayerDetector {
    public boolean isMindFlayerSignal(String signal) {
        if (signal == null || signal.trim().isEmpty()) {
            return false;
        }

        if (!signal.startsWith("UD-")) {
            return false;
        }

        String payload = signal.substring(3);

        if (payload.length() < 6) {
            return false;
        }

        int energy = 0;
        boolean hasAlpha = false;
        boolean hasDigit = false;

        for (int i = 0; i < payload.length(); i++) {
            char c = payload.charAt(i);

            if (Character.isUpperCase(c)) {
                hasAlpha = true;
                energy += (c - 'A' + 1);
            } else if (Character.isDigit(c)) {
                hasDigit = true;
                energy += (c - '0');
            } else if (c == '#') {
                energy += 10;
            } else if (c == '!') {
                energy -= 5;
            } else {
                return false;
            }

            if (energy > 100) {
                return true;
            }

            if (energy < 0) {
                return false;
            }
        }

        if (hasAlpha && hasDigit) {
            return energy % 2 == 0;
        }

        if (hasDigit) {
            return energy > 21;
        }
        return false;
    }
}