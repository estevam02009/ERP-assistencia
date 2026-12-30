<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
        $productId = $this->route('product')?->id;

        return [
            'category_id'   =>  ['nullable', 'integer', 'exists:categories,id'],
            'sku'   =>  [
                'nullable',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'barcode'   =>  ['nullable', 'string', 'max:50'],
            'name'  =>  ['required', 'string', 'max:255'],
            'description'   =>  ['nullable', 'string'],
            'cost_price'    =>  ['required', 'numeric', 'min:0'],
            'sale_price'    =>  ['required', 'numeric', 'min:0'],
            'min_stock_alert'   =>  ['required', 'integer', 'min:0'],
            'location'  =>  ['nullable', 'string', 'max:50'],
            'is_active' =>  ['boolean'],
        ];
    }

    public function messages() : array
    {
        return [
            'name_required' =>  'O nome da peça ou produto é obrigatório.',
            'sku.unique'    =>  'Já existe outro produto cadstrado com este código SKU.',
            'sale.price.required'   =>  'Informe o preço da venda.',
        ];
    }
}
