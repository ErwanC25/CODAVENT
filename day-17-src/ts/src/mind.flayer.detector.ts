export class MindFlayerDetector {
    public isMindFlayerSignal(signal: string | null): boolean {
        if (signal === null || signal.trim() === "") {
            return false;
        }

        if (!signal.startsWith("UD-")) {
            return false;
        }

        const payload = signal.substring(3);

        if (payload.length < 6) {
            return false;
        }

        let energy = 0;
        let hasAlpha = false;
        let hasDigit = false;

        for (let i = 0; i < payload.length; i++) {
            const c = payload[i];

            if (c >= 'A' && c <= 'Z') {
                hasAlpha = true;
                energy += (c.charCodeAt(0) - 'A'.charCodeAt(0) + 1);
            } else if (c >= '0' && c <= '9') {
                hasDigit = true;
                energy += (c.charCodeAt(0) - '0'.charCodeAt(0));
            } else if (c === '#') {
                energy += 10;
            } else if (c === '!') {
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
            return energy % 2 === 0;
        }

        if (hasDigit) {
            return energy > 21;
        }
        return false;
    }
}