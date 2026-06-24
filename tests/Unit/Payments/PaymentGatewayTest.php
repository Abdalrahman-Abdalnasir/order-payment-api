<?php

namespace Tests\Unit\Payments;

use App\Enums\PaymentStatus;
use App\Payments\Gateways\CreditCardGateway;
use App\Payments\Gateways\PayPalGateway;
use App\Payments\PaymentGatewayManager;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    #[Test]
    public function credit_card_gateway_accepts_valid_luhn_card_with_even_last_digit(): void
    {
        $gateway = new CreditCardGateway;

        $result = $gateway->process('pay-1', 100.00, [
            'card_number' => '4242424242424242',
        ]);

        $this->assertTrue($result->isSuccessful());
        $this->assertSame(PaymentStatus::Successful, $result->status);
    }

    #[Test]
    public function credit_card_gateway_declines_invalid_card(): void
    {
        $gateway = new CreditCardGateway;

        $result = $gateway->process('pay-2', 100.00, [
            'card_number' => '1234',
        ]);

        $this->assertFalse($result->isSuccessful());
        $this->assertSame('Invalid card number.', $result->failureReason);
    }

    #[Test]
    public function paypal_gateway_succeeds_with_valid_email(): void
    {
        $gateway = new PayPalGateway;

        $result = $gateway->process('pay-3', 50.00, [
            'paypal_email' => 'user@example.com',
        ]);

        $this->assertTrue($result->isSuccessful());
    }

    #[Test]
    public function paypal_gateway_fails_when_email_contains_fail(): void
    {
        $gateway = new PayPalGateway;

        $result = $gateway->process('pay-4', 50.00, [
            'paypal_email' => 'fail@example.com',
        ]);

        $this->assertFalse($result->isSuccessful());
    }

    #[Test]
    public function gateway_manager_resolves_correct_gateway(): void
    {
        $manager = new PaymentGatewayManager([
            new CreditCardGateway,
            new PayPalGateway,
        ]);

        $gateway = $manager->resolve('credit_card');

        $this->assertSame('credit_card', $gateway->getName());
    }

    #[Test]
    public function gateway_manager_throws_for_unsupported_method(): void
    {
        $manager = new PaymentGatewayManager([
            new CreditCardGateway,
            new PayPalGateway,
        ]);

        $this->expectException(\App\Exceptions\UnsupportedPaymentMethodException::class);

        $manager->resolve('bitcoin');
    }
}
