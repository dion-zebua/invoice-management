<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Invoice $invoice */
        $invoice = $this->route('invoice');

        return $user->role === 'admin'
            || $invoice->user_id === $user->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:unpaid,paid'],
            'order_at' => ['required', 'date'],
            'expire_at' => ['required', 'date', 'after:order_at'],
        ];
    }
}
