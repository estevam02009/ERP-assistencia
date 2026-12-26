<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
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
            'name'  =>  ['reqired', 'string', 'max:255'],
            'document'  =>  [
                'nullable',
                'string',
                'max:20',
                Rule::unique('customers', 'document')->ignore($customerId),
            ],
            'email'         =>  ['nullable', 'email', 'max:255'],
            'phone'         =>  ['required', 'string', 'max:20'],
            'whatsapp'      =>  ['nullable', 'string', 'max:20'],
            'zip_code'      =>  ['nullable', 'string', 'max:10'],
            'street'        =>  ['nullable', 'string', 'max:255'],
            'number'        =>  ['nullable', 'string', 'max:20'],
            'neifhborhood'  =>  ['nullable', 'string', 'max:100'],
            'city'          =>  ['nullable', 'string', 'max:100'],
            'state'         =>  ['nullable', 'string', 'size:2'],
            'notes'         =>  ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.requred'      =>  'O nome ou razão social do cliente é obrigatório.',
            'document.unique'   =>  'Já existe outro cliente cadastrado com este CPF/CNPJ.',
            'phone.required'    =>  'Informe um telefone de contato.',
        ];
    }
}
