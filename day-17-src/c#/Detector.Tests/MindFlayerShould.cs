using NFluent;

namespace Detector.Tests;

public class MindFlayerDetectorTests
{
    private readonly MindFlayerDetector _detector = new();

    [Fact]
    public void Should_reject_null()
    {
        Check.That(_detector.IsMindFlayerSignal(null)).IsFalse();
    }

    [Fact]
    public void Should_reject_blank()
    {
        Check.That(_detector.IsMindFlayerSignal("")).IsFalse();
    }


    [Fact]
    public void Should_reject_empty_signal()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ABCDEF")).IsFalse();
    }

    [Fact]
    public void Should_reject_without_prefix()
    {
        Check.That(_detector.IsMindFlayerSignal("XX-ABC123")).IsFalse();
    }

    [Fact]
    public void Should_detect_strong_signal()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ZZZZZZ")).IsTrue();
    }

    [Fact]
    public void Should_detect_strong_signal2()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ZZZZZZ")).IsTrue();
    }

    [Fact]
    public void Should_reject_weak_signal()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-A1")).IsFalse();
    }

    [Fact]
    public void Should_accept_mixed_signal_with_even_energy()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-A1A1A1")).IsTrue();
    }

    [Fact]
    public void Should_reject_mixed_signal_with_odd_energy()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-A1A1A2")).IsFalse();
    }

    [Fact]
    public void Should_accept_high_digit_energy()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-999999")).IsTrue();
    }

    [Fact]
    public void Should_accept_high()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-11#99190")).IsTrue();
    }

    [Fact]
    public void Should_not_accept()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!")).IsFalse();
    }

    [Fact]
    public void Should_reject_invalid_char()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ABC$12")).IsFalse();
    }

    //ajout 

    [Fact]
    public void Should_accept_payload_with_exactly_six_characters()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ABC123")).IsTrue(); // verifi si y'a 6 caractere
    }

    [Fact]
    public void Should_reject_energy_exactly_one_hundred()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-##########")).IsFalse(); //signal contient 10
    }

    [Fact]
    public void Should_reject_digit_payload_at_twenty_one()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-123456")).IsFalse();
    }

    [Fact]
    public void Should_accept_digit_payload_above_twenty_one()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-1234567")).IsTrue();
    }

    [Fact]
    public void Should_reject_only_when_energy_is_negative()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-##!!!!A1")).IsTrue();
    }

    [Fact]
    public void Should_reject_letters_only_even_energy()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-AAAAAB")).IsFalse();
        Check.That(_detector.IsMindFlayerSignal("UD-AAAAAC")).IsFalse();
    }

    [Fact]
    public void Should_reject_lowercase_letters()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-abcdef")).IsFalse();
    }

    [Fact]
    public void Should_accept_when_energy_becomes_above_one_hundred()
    {
        Check.That(_detector.IsMindFlayerSignal("UD-ZZZZ10")).IsTrue();
    }

}