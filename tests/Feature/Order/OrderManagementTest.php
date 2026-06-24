<?php

namespace Tests\Feature\Order;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order_with_calculated_total(): void
    {
        $this->actingAsApiUser();

        $response = $this->postJson('/api/orders', [
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'items' => [
                ['product_name' => 'Laptop', 'quantity' => 1, 'price' => 999.99],
                ['product_name' => 'Mouse', 'quantity' => 2, 'price' => 25.50],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.total', '1050.99')
            ->assertJsonPath('data.customer_name', 'Jane Doe')
            ->assertJsonCount(2, 'data.items');

        $this->assertDatabaseHas('orders', [
            'customer_email' => 'jane@example.com',
            'total' => 1050.99,
        ]);
    }

    public function test_user_can_list_orders_with_status_filter(): void
    {
        $user = $this->actingAsApiUser();

        Order::factory()->for($user)->create(['status' => OrderStatus::Pending]);
        Order::factory()->for($user)->confirmed()->create();

        $response = $this->getJson('/api/orders?status=confirmed');

        $response->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_user_can_update_order(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->create();

        $response = $this->putJson("/api/orders/{$order->id}", [
            'status' => OrderStatus::Confirmed->value,
            'customer_name' => 'Updated Name',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.status', OrderStatus::Confirmed->value)
            ->assertJsonPath('data.customer_name', 'Updated Name');
    }

    public function test_user_can_delete_order_without_payments(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->create();

        $response = $this->deleteJson("/api/orders/{$order->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_user_cannot_delete_order_with_payments(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->confirmed()->create();
        Payment::factory()->for($order)->create();

        $response = $this->deleteJson("/api/orders/{$order->id}");

        $response->assertUnprocessable()
            ->assertJson([
                'message' => 'Order cannot be deleted because it has associated payments.',
            ]);
    }

    public function test_create_order_validation_errors(): void
    {
        $this->actingAsApiUser();

        $response = $this->postJson('/api/orders', [
            'customer_name' => '',
            'items' => [],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['customer_name', 'customer_email', 'items']);
    }
}
