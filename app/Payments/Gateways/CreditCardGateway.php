<?php

namespace App\Payments\Gateways;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Payments\Contracts\PaymentGatewayInterface;
use App\Payments\DataTransferObjects\PaymentGatewayResult;
use Illuminate\Support\Str;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'credit_card';
    }

    public function supports(string $paymentMethod): bool
    {
        return $paymentMethod === PaymentMethod::CreditCard->value;
    }

    public function process(string $paymentId, float $amount, array $metadata = []): PaymentGatewayResult
    {
        $cardNumber = $metadata['card_number'] ?? null;

        if (! $cardNumber || ! $this->passesLuhnCheck($cardNumber)) {
            return new PaymentGatewayResult(
                status: PaymentStatus::Failed,
                transactionReference: 'cc_'.Str::uuid(),
                response: ['gateway' => $this->getName()],
                failureReason: 'Invalid card number.',
            );
        }

        $lastDigit = (int) substr(preg_replace('/\D/', '', $cardNumber), -1);
        $status = $lastDigit % 2 === 0 ? PaymentStatus::Successful : PaymentStatus::Failed;

        return new PaymentGatewayResult(
            status: $status,
            transactionReference: 'cc_'.Str::uuid(),
            response: [
                'gateway' => $this->getName(),
                'authorization_code' => strtoupper(Str::random(8)),
                'amount' => $amount,
            ],
            failureReason: $status === PaymentStatus::Failed ? 'Card declined by issuer.' : null,
        );
    }

    private function passesLuhnCheck(string $cardNumber): bool
    {
        $digits = array_reverse(str_split(preg_replace('/\D/', '', $cardNumber)));
        $sum = 0;

        foreach ($digits as $index => $digit) {
            $value = (int) $digit;

            if ($index % 2 === 1) {
                $value *= 2;
                if ($value > 9) {
                    $value -= 9;
                }
            }

            $sum += $value;
        }

        return count($digits) >= 13 && $sum % 10 === 0;
    }
}
