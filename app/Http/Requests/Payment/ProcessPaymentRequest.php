<?php

namespace App\Http\Requests\Payment;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $method = $this->input('payment_method');

        return [
            'payment_id' => ['nullable', 'string', 'max:255', 'unique:payments,payment_id'],
            'payment_method' => ['required', Rule::in(PaymentMethod::values())],
            'metadata' => ['nullable', 'array'],
            'metadata.card_number' => [
                Rule::requiredIf($method === PaymentMethod::CreditCard->value),
                'string',
            ],
            'metadata.paypal_email' => [
                Rule::requiredIf($method === PaymentMethod::PayPal->value),
                'email',
            ],
        ];
    }
}
