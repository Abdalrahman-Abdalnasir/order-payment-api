<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $payments = $this->paymentService->list(
            orderId: $request->query('order_id') ? (int) $request->query('order_id') : null,
            perPage: (int) $request->query('per_page', 15),
        );

        return PaymentResource::collection($payments);
    }

    public function show(string $paymentId): JsonResponse
    {
        $payment = $this->paymentService->find($paymentId);

        if ($payment === null) {
            return response()->json([
                'message' => 'Payment not found.',
            ], 404);
        }

        return response()->json([
            'data' => new PaymentResource($payment),
        ]);
    }

    public function store(ProcessPaymentRequest $request, Order $order): JsonResponse
    {
        $payment = $this->paymentService->process($order, $request->validated());

        $statusCode = $payment->status->value === 'successful' ? 201 : 422;

        return response()->json([
            'message' => $payment->status->value === 'successful'
                ? 'Payment processed successfully.'
                : 'Payment processing failed.',
            'data' => new PaymentResource($payment),
        ], $statusCode);
    }
}
