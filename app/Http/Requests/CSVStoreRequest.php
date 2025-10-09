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
            'customer_id' => 'required|string',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string',
            'reference_no' => 'required|string',
            'date_time' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Customer ID is required.',
            'customer_name.required' => 'Customer name is required.',
            'customer_email.required' => 'Customer email is required.',
            'customer_email.email' => 'Customer email must be a valid email address.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a number.',
            'amount.min' => 'Amount must be at least 0.01.',
            'currency.required' => 'Currency is required.',
            'reference_no.required' => 'Reference number is required.',
            'date_time.required' => 'Date and time are required.',
            'date_time.date' => 'Date and time must be a valid date.',
        ];
    }
}
