<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnsupportedPaymentMethodException extends Exception
{
    public function __construct(string $paymentMethod)
    {
        parent::__construct("Payment method [{$paymentMethod}] is not supported.");
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
