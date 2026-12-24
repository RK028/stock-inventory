<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trim the name and store product codes in upper case (e.g. " prd-00013 " -> "PRD-00013").
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'code' => is_string($this->code) ? strtoupper(trim($this->code)) : $this->code,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-_]+$/', 'unique:products,code'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'stock_on_hand' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'A product with this code already exists.',
            'code.regex' => 'The code may only contain letters, numbers, dashes and underscores.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tax_percentage' => 'tax percentage',
            'stock_on_hand' => 'opening stock',
        ];
    }
}
