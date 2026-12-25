<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceOrderRequest extends FormRequest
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
            'customer_id' => ['required', 'integer', 'exists:customers.id'],
            'equipment_id' => [
                'required',
                'integer',
                Rule::exists('equipments', 'id')->where(function ($query) {
                    $query->where('customer_id', $this->input('customer_id'));
                }),
            ],
            'technician_id' => ['nullable', 'integer', 'exists:users.id'],
            'reported_defect' => ['required', 'string', 'min:5'],
            'device_password' => ['nullable', 'string', 'max:100'],
            'accessories_included' => ['nullable', 'string'],
            'physical_condition' => ['nullable', 'string'],
            'estimated_completion_date' => ['nullable', 'date'],
            'warranty_days' => ['required', 'integer', 'min:0', 'max:3650'],
        ];
    }

    public function messages(): array
    {
        return [
            'equipment_id.exists' => 'O equipamento selecionado não pertence ao cliente informado.',
            'reported_defect.required' => 'Informe o defeito relatado pelo cliente.',
            'reported_defect.min' => 'Descreva o defeito com pelo menos 5 caracteres.',
        ];
    }
}
