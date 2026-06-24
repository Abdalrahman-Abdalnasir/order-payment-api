<?php

namespace App\Repositories\Contracts;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PaymentRepositoryInterface
{
    public function paginate(?int $orderId = null, int $perPage = 15): LengthAwarePaginator;

    public function findByPaymentId(string $paymentId): ?Payment;

    public function create(array $attributes): Payment;

    public function update(Payment $payment, array $attributes): Payment;
}
