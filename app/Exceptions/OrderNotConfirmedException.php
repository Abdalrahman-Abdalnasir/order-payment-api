<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderNotConfirmedException extends Exception
{
    public function __construct()
    {
        parent::__construct('Payments can only be processed for orders in confirmed status.');
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
