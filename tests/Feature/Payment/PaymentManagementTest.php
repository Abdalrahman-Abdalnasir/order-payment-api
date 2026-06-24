<?php

namespace Tests\Feature\Payment;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_can_be_processed_for_confirmed_order(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->confirmed()->create(['total' => 100.00]);

        $response = $this->postJson("/api/orders/{$order->id}/payments", [
            'payment_method' => 'credit_card',
            'metadata' => [
                'card_number' => '4242424242424242',
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', PaymentStatus::Successful->value)
            ->assertJsonPath('data.order_id', $order->id);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => PaymentStatus::Successful->value,
        ]);
    }

    public function test_payment_fails_for_pending_order(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::Pending]);

        $response = $this->postJson("/api/orders/{$order->id}/payments", [
            'payment_method' => 'credit_card',
            'metadata' => [
                'card_number' => '4111111111111112',
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJson([
                'message' => 'Payments can only be processed for orders in confirmed status.',
            ]);
    }

    public function test_failed_credit_card_payment_returns_422(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->confirmed()->create(['total' => 50.00]);

        $response = $this->postJson("/api/orders/{$order->id}/payments", [
            'payment_method' => 'credit_card',
            'metadata' => [
                'card_number' => '4111111111111111',
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('data.status', PaymentStatus::Failed->value);
    }

    public function test_paypal_payment_can_be_processed(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->confirmed()->create(['total' => 75.00]);

        $response = $this->postJson("/api/orders/{$order->id}/payments", [
            'payment_method' => 'paypal',
            'metadata' => [
                'paypal_email' => 'buyer@example.com',
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.payment_method', 'paypal')
            ->assertJsonPath('data.gateway', 'paypal');
    }

    public function test_user_can_list_payments_filtered_by_order(): void
    {
        $user = $this->actingAsApiUser();
        $order = Order::factory()->for($user)->confirmed()->create();

        $this->postJson("/api/orders/{$order->id}/payments", [
            'payment_method' => 'paypal',
            'metadata' => ['paypal_email' => 'buyer@example.com'],
        ]);

        $response = $this->getJson("/api/payments?order_id={$order->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
