<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WebhookPaymentRequest extends FormRequest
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
            'reference'            => ['nullable', 'string', 'max:255'],
            'transaction_id'       => ['nullable', 'string', 'max:255'],
            'payment_id'           => ['nullable', 'string', 'max:255'],
            'id'                   => ['nullable', 'string', 'max:255'],
            'purchaseReference'    => ['nullable', 'string', 'max:255'],
            'purchase_reference'   => ['nullable', 'string', 'max:255'],
            'data'                 => ['nullable', 'array'],
            'data.reference'       => ['nullable', 'string', 'max:255'],
            'data.transaction_id'  => ['nullable', 'string', 'max:255'],
            'signature'            => ['nullable', 'string', 'max:512'],
            'status'               => ['nullable', 'string', 'max:50'],
            'amount'               => ['nullable', 'numeric'],
        ];
    }
}
