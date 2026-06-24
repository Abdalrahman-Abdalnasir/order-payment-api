<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Exceptions\OrderNotConfirmedException;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\PaymentGatewayManager;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly PaymentGatewayManager $gatewayManager,
    ) {}

    public function list(?int $orderId = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->paymentRepository->paginate($orderId, $perPage);
    }

    public function find(string $paymentId): ?Payment
    {
        return $this->paymentRepository->findByPaymentId($paymentId);
    }

    public function process(Order $order, array $data): Payment
    {
        if (! $order->isConfirmed()) {
            throw new OrderNotConfirmedException;
        }

        $paymentMethod = $data['payment_method'];
        $gateway = $this->gatewayManager->resolve($paymentMethod);
        $paymentId = $data['payment_id'] ?? (string) Str::uuid();

        $payment = $this->paymentRepository->create([
            'payment_id' => $paymentId,
            'order_id' => $order->id,
            'status' => PaymentStatus::Pending,
            'payment_method' => $paymentMethod,
            'gateway' => $gateway->getName(),
            'amount' => $order->total,
        ]);

        $result = $gateway->process(
            paymentId: $paymentId,
            amount: (float) $order->total,
            metadata: $data['metadata'] ?? [],
        );

        return $this->paymentRepository->update($payment, [
            'status' => $result->status,
            'gateway_response' => array_merge($result->response, [
                'transaction_reference' => $result->transactionReference,
                'failure_reason' => $result->failureReason,
            ]),
        ]);
    }
}
