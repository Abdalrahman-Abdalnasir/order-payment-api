<?php

namespace App\Payments\DataTransferObjects;

use App\Enums\PaymentStatus;

readonly class PaymentGatewayResult
{
    public function __construct(
        public PaymentStatus $status,
        public string $transactionReference,
        public array $response = [],
        public ?string $failureReason = null,
    ) {}

    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::Successful;
    }
}
