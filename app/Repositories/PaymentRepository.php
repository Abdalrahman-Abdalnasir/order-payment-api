<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function paginate(?int $orderId = null, int $perPage = 15): LengthAwarePaginator
    {
        return Payment::query()
            ->with('order')
            ->when($orderId, fn ($query) => $query->where('order_id', $orderId))
            ->latest()
            ->paginate($perPage);
    }

    public function findByPaymentId(string $paymentId): ?Payment
    {
        return Payment::with('order')->where('payment_id', $paymentId)->first();
    }

    public function create(array $attributes): Payment
    {
        return Payment::create($attributes);
    }

    public function update(Payment $payment, array $attributes): Payment
    {
        $payment->update($attributes);

        return $payment->fresh('order');
    }
}
