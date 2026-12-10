<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Informasi invoice
            'order_at' => ['required', 'date'],
            'expire_at' => ['required', 'date', 'after_:order_at'],
            'status' => ['required', 'in:paid,unpaid'],

            // Informasi client
            'client_name' => ['required', 'string', 'max:255'],
            'client_company' => ['nullable', 'string', 'max:255'],
            'client_phone' => ['nullable', 'string', 'max:255'],
            'client_address' => ['nullable', 'string', 'max:255'],

            // Pembayaran
            'discount' => ['nullable', 'integer', 'min:0'],
            'tax' => ['nullable', 'boolean'],
            'down_payment' => ['nullable', 'integer', 'min:0'],

            // Item invoice
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'integer', 'min:0'],
        ];
    }
}
