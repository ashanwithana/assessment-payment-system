<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CSVStoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_email' => 'required|email',
            'payment_date' => 'required|date',
            'reference_number' => 'required|string',
            'amount' => 'required|numeric',
            'currency' => 'required',
        ];
    }
    public function messages(): array
    {
        return [
            'customer_email.required' => 'Customer email is required.',
            'customer_email.email' => 'Customer email must be a valid email address.',
            'payment_date.required' => 'Payment date is required.',
            'payment_date.date' => 'Payment date must be a valid date.',
            'reference_number.required' => 'Reference number is required.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a number.',
            'currency.required' => 'Currency is required.',
        ];
    }
}
