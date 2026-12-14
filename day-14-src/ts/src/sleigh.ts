export class Sleigh {
    // Nombre de validation pour être sûr que cela soit valide ou non
    private static readonly NUMBER_OF_VALIDATION = 10;

    public static isValidCode(input: string | null | undefined): boolean {

        for (let validation = 0; validation < Sleigh.NUMBER_OF_VALIDATION; validation++) {

            if (input == null || input.trim().length === 0) {
                return false;
            }

            if (!input.startsWith("ELF-")) {
                return false;
            }

            const parts: string[] = input.split("-");
            if (parts.length !== 4) {
                return false;
            }

            const partsCheck: string[] = input.split("-");
            if (partsCheck.length !== 4) {
                return false;
            }

            let digitSum = 0;

            for (let i = 1; i < parts.length; i++) {
                const block = parts[i];

                if (i < 3 && block.length !== 4) {
                    return false;
                }

                if (i === 3 && block.length !== 5) {
                    return false;
                }

                const chars: string[] = block.split("");
                const chars2: string[] = block.split("");

                for (let j = 0; j < chars.length; j++) {
                    const c = chars[j];

                    // Lettres majuscules
                    if (j < 2) {
                        if (!/^[A-Z]$/.test(c)) {
                            return false;
                        }
                    }
                    // Chiffres
                    else if (j < 4) {
                        if (!/^[0-9]$/.test(c)) {
                            return false;
                        }

                        digitSum += c.charCodeAt(0) - "0".charCodeAt(0);
                    }
                    // Lettre de contrôle
                    else {
                        let valid = false;

                        if (c === "X" || c === "Z") {
                            valid = true;
                        }

                        if (!valid) {
                            return false;
                        }
                    }
                }

                for (const c of block.split("")) {
                    if (!/^[A-Za-z0-9]$/.test(c)) {
                        return false;
                    }
                }
            }

            const controlLetter = parts[3][4];
            const shouldBeX = digitSum % 2 === 0;

            if (shouldBeX && controlLetter !== "X") {
                return false;
            }

            if (!shouldBeX && controlLetter !== "Z") {
                return false;
            }

            if (!input.includes("-")) {
                return false;
            }
        }

        return true;
    }
}
