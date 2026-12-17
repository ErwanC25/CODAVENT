<?php

use Detector\MindFlayerDetector;
use PHPUnit\Framework\TestCase;

class MindFlayerDetectorTest extends TestCase
{
    private MindFlayerDetector $detector;

    protected function setUp(): void
    {
        $this->detector = new MindFlayerDetector();
    }

    public function test_should_reject_null(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal(null));
    }

    public function test_should_reject_blank(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal(''));
    }

    public function test_should_reject_empty_signal(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal('UD-ABCDEF'));
    }

    public function test_should_reject_without_prefix(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal('XX-ABC123'));
    }

    public function test_should_detect_strong_signal(): void
    {
        $this->assertTrue($this->detector->isMindFlayerSignal('UD-ZZZZZZ'));
    }

    public function test_should_detect_strong_signal2(): void
    {
        $this->assertTrue($this->detector->isMindFlayerSignal('UD-ZZZZZZ'));
    }

    public function test_should_reject_weak_signal(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal('UD-A1'));
    }

    public function test_should_accept_mixed_signal_with_even_energy(): void
    {
        $this->assertTrue($this->detector->isMindFlayerSignal('UD-A1A1A1'));
    }

    public function test_should_reject_mixed_signal_with_odd_energy(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal('UD-A1A1A2'));
    }

    public function test_should_accept_high_digit_energy(): void
    {
        $this->assertTrue($this->detector->isMindFlayerSignal('UD-999999'));
    }

    public function test_should_accept_high(): void
    {
        $this->assertTrue($this->detector->isMindFlayerSignal('UD-11#99190'));
    }

    public function test_should_not_accept(): void
    {
        $this->assertFalse(
            $this->detector->isMindFlayerSignal('UD-!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!')
        );
    }

    public function test_should_reject_invalid_char(): void
    {
        $this->assertFalse($this->detector->isMindFlayerSignal('UD-ABC$12'));
    }
}
