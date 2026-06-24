<?php

namespace App\Payments;

use App\Exceptions\UnsupportedPaymentMethodException;
use App\Payments\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Collection;

class PaymentGatewayManager
{
    /** @var Collection<int, PaymentGatewayInterface> */
    private Collection $gateways;

    public function __construct(iterable $gateways)
    {
        $this->gateways = collect($gateways);
    }

    public function resolve(string $paymentMethod): PaymentGatewayInterface
    {
        $gateway = $this->gateways->first(
            fn (PaymentGatewayInterface $gateway) => $gateway->supports($paymentMethod)
        );

        if ($gateway === null) {
            throw new UnsupportedPaymentMethodException($paymentMethod);
        }

        return $gateway;
    }

    /** @return array<int, string> */
    public function supportedMethods(): array
    {
        return $this->gateways
            ->flatMap(fn (PaymentGatewayInterface $gateway) => collect(config('payment.method_map', []))
                ->filter(fn (string $gatewayName) => $gatewayName === $gateway->getName())
                ->keys())
            ->unique()
            ->values()
            ->all();
    }
}
