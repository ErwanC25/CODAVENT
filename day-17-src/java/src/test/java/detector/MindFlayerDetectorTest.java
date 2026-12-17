package detector;

import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;

class MindFlayerDetectorTest {
    private final MindFlayerDetector detector = new MindFlayerDetector();

    @Test
    void should_reject_null() {
        assertThat(detector.isMindFlayerSignal(null)).isFalse();
    }

    @Test
    void should_reject_blank() {
        assertThat(detector.isMindFlayerSignal("")).isFalse();
    }

    @Test
    void should_reject_empty_signal() {
        assertThat(detector.isMindFlayerSignal("UD-ABCDEF")).isFalse();
    }

    @Test
    void should_reject_without_prefix() {
        assertThat(detector.isMindFlayerSignal("XX-ABC123")).isFalse();
    }

    @Test
    void should_detect_strong_signal() {
        assertThat(detector.isMindFlayerSignal("UD-ZZZZZZ")).isTrue();
    }

    @Test
    void should_detect_strong_signal2() {
        assertThat(detector.isMindFlayerSignal("UD-ZZZZZZ")).isTrue();
    }

    @Test
    void should_reject_weak_signal() {
        assertThat(detector.isMindFlayerSignal("UD-A1")).isFalse();
    }

    @Test
    void should_accept_mixed_signal_with_even_energy() {
        assertThat(detector.isMindFlayerSignal("UD-A1A1A1")).isTrue();
    }

    @Test
    void should_reject_mixed_signal_with_odd_energy() {
        assertThat(detector.isMindFlayerSignal("UD-A1A1A2")).isFalse();
    }

    @Test
    void should_accept_high_digit_energy() {
        assertThat(detector.isMindFlayerSignal("UD-999999")).isTrue();
    }

    @Test
    void should_accept_high() {
        assertThat(detector.isMindFlayerSignal("UD-11#99190")).isTrue();
    }

    @Test
    void should_not_accept() {
        assertThat(detector.isMindFlayerSignal("UD-!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!")).isFalse();
    }

    @Test
    void should_reject_invalid_char() {
        assertThat(detector.isMindFlayerSignal("UD-ABC$12")).isFalse();
    }
}