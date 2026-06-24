<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function paginate(?string $status = null, int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Order;

    public function create(array $attributes, array $items): Order;

    public function update(Order $order, array $attributes, ?array $items = null): Order;

    public function delete(Order $order): void;
}
