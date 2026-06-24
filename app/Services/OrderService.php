<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\OrderHasPaymentsException;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
    ) {}

    public function list(?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->paginate($status, $perPage);
    }

    public function find(int $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

    public function create(int $userId, array $data): Order
    {
        $items = $this->normalizeItems($data['items']);
        $total = collect($items)->sum('subtotal');

        return $this->orderRepository->create([
            'user_id' => $userId,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'status' => $data['status'] ?? OrderStatus::Pending->value,
            'total' => $total,
        ], $items);
    }

    public function update(Order $order, array $data): Order
    {
        $attributes = array_filter([
            'customer_name' => $data['customer_name'] ?? null,
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => array_key_exists('customer_phone', $data) ? $data['customer_phone'] : null,
            'status' => $data['status'] ?? null,
        ], fn ($value) => $value !== null);

        $items = isset($data['items']) ? $this->normalizeItems($data['items']) : null;

        if ($items !== null) {
            $attributes['total'] = collect($items)->sum('subtotal');
        }

        return $this->orderRepository->update($order, $attributes, $items);
    }

    public function delete(Order $order): void
    {
        if ($order->hasPayments()) {
            throw new OrderHasPaymentsException;
        }

        $this->orderRepository->delete($order);
    }

    private function normalizeItems(array $items): array
    {
        return collect($items)->map(function (array $item) {
            $quantity = (int) $item['quantity'];
            $unitPrice = (float) $item['price'];

            return [
                'product_name' => $item['product_name'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => round($quantity * $unitPrice, 2),
            ];
        })->all();
    }
}
