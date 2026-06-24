<?php

namespace App\Payments\Gateways;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Payments\Contracts\PaymentGatewayInterface;
use App\Payments\DataTransferObjects\PaymentGatewayResult;
use Illuminate\Support\Str;

class PayPalGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'paypal';
    }

    public function supports(string $paymentMethod): bool
    {
        return $paymentMethod === PaymentMethod::PayPal->value;
    }

    public function process(string $paymentId, float $amount, array $metadata = []): PaymentGatewayResult
    {
        $email = $metadata['paypal_email'] ?? null;

        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return new PaymentGatewayResult(
                status: PaymentStatus::Failed,
                transactionReference: 'pp_'.Str::uuid(),
                response: ['gateway' => $this->getName()],
                failureReason: 'Invalid PayPal email address.',
            );
        }

        $status = str_contains($email, 'fail') ? PaymentStatus::Failed : PaymentStatus::Successful;

        return new PaymentGatewayResult(
            status: $status,
            transactionReference: 'pp_'.Str::uuid(),
            response: [
                'gateway' => $this->getName(),
                'payer_email' => $email,
                'amount' => $amount,
            ],
            failureReason: $status === PaymentStatus::Failed ? 'PayPal account could not be charged.' : null,
        );
    }
}
