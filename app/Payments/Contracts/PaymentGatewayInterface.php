<?php

namespace App\Payments\Contracts;

use App\Payments\DataTransferObjects\PaymentGatewayResult;

interface PaymentGatewayInterface
{
    public function getName(): string;

    public function supports(string $paymentMethod): bool;

    public function process(string $paymentId, float $amount, array $metadata = []): PaymentGatewayResult;
}
