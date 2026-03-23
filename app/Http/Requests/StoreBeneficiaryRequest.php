<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBeneficiaryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;// Autoriser tout le monde pour cet Exercice
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255', 
            'iban' => [
                'required', 
                'string',  
                'regex:/^[A-Z]{2}\d{2}[A-Z0-9]{1,30}$/', // Validate IBAN format
                'unique:beneficiaries,iban', 
            ],
        ];
    }

    public function messages()
    {
        return [
            'iban.regex' => 'Invalid IBAN format.',
            'iban.unique' => 'Cet IBAN est déjà utilisé.',

        ];
    }
}
