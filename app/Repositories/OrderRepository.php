<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{
    public function paginate(?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return Order::query()
            ->with(['items', 'payments'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?Order
    {
        return Order::with(['items', 'payments'])->find($id);
    }

    public function create(array $attributes, array $items): Order
    {
        return DB::transaction(function () use ($attributes, $items) {
            $order = Order::create($attributes);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order->load(['items', 'payments']);
        });
    }

    public function update(Order $order, array $attributes, ?array $items = null): Order
    {
        return DB::transaction(function () use ($order, $attributes, $items) {
            $order->update($attributes);

            if ($items !== null) {
                $order->items()->delete();

                foreach ($items as $item) {
                    $order->items()->create($item);
                }
            }

            return $order->fresh(['items', 'payments']);
        });
    }

    public function delete(Order $order): void
    {
        $order->delete();
    }
}
