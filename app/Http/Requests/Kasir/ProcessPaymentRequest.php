<?php

namespace App\Http\Requests\Kasir;

use App\Enums\PaymentMethod;
use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

class ProcessPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isKasir();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'payment_method' => ['required', new Enum(PaymentMethod::class)],
            'amount_paid' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator): void {
            $order = $this->route('order');
            if ($order instanceof Order) {
                $paymentMethod = $this->input('payment_method');
                $amountPaid = (int) $this->input('amount_paid');

                if ($paymentMethod === PaymentMethod::Tunai->value && $amountPaid < $order->total_amount) {
                    $validator->errors()->add(
                        'amount_paid',
                        'Nominal pembayaran tunai (Rp '.number_format($amountPaid, 0, ',', '.').') kurang dari total tagihan (Rp '.number_format($order->total_amount, 0, ',', '.').').'
                    );
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'amount_paid.required' => 'Nominal uang yang diterima wajib diisi.',
            'amount_paid.integer' => 'Nominal pembayaran harus berupa angka.',
            'amount_paid.min' => 'Nominal pembayaran tidak valid.',
        ];
    }
}
