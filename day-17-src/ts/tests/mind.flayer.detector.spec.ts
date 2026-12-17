import {MindFlayerDetector} from "../src/mind.flayer.detector";

describe("MindFlayerDetector", () => {
    let detector: MindFlayerDetector;

    beforeEach(() => {
        detector = new MindFlayerDetector();
    });

    test("should reject null", () => {
        expect(detector.isMindFlayerSignal(null)).toBeFalsy();
    });

    test("should reject blank", () => {
        expect(detector.isMindFlayerSignal("")).toBeFalsy();
    });

    test("should reject empty signal", () => {
        expect(detector.isMindFlayerSignal("UD-ABCDEF")).toBeFalsy();
    });

    test("should reject without prefix", () => {
        expect(detector.isMindFlayerSignal("XX-ABC123")).toBeFalsy();
    });

    test("should detect strong signal", () => {
        expect(detector.isMindFlayerSignal("UD-ZZZZZZ")).toBeTruthy();
    });

    test("should detect strong signal2", () => {
        expect(detector.isMindFlayerSignal("UD-ZZZZZZ")).toBeTruthy();
    });

    test("should reject weak signal", () => {
        expect(detector.isMindFlayerSignal("UD-A1")).toBeFalsy();
    });

    test("should accept mixed signal with even energy", () => {
        expect(detector.isMindFlayerSignal("UD-A1A1A1")).toBeTruthy();
    });

    test("should reject mixed signal with odd energy", () => {
        expect(detector.isMindFlayerSignal("UD-A1A1A2")).toBeFalsy();
    });

    test("should accept high digit energy", () => {
        expect(detector.isMindFlayerSignal("UD-999999")).toBeTruthy();
    });

    test("should accept high", () => {
        expect(detector.isMindFlayerSignal("UD-11#99190")).toBeTruthy();
    });

    test("should not accept", () => {
        expect(
            detector.isMindFlayerSignal("UD-!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!")
        ).toBeFalsy();
    });

    test("should reject invalid char", () => {
        expect(detector.isMindFlayerSignal("UD-ABC$12")).toBeFalsy();
    });
});