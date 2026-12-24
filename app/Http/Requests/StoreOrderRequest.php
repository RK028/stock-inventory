<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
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
     * Only the customer's name and email, products and quantities come from the client.
     * Prices, tax and totals are always calculated on the server from the products table.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // The customer is identified by email: an existing customer is reused, a new email creates one.
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'string', 'email', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Once the basic rules pass, check each requested quantity against stock on hand.
     *
     * This gives the client a clear error early. The order code must still re-check stock
     * inside a locked transaction, since stock can change between validation and saving.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $items = $this->input('items', []);
                $products = Product::whereIn('id', array_column($items, 'product_id'))->get()->keyBy('id');

                foreach ($items as $index => $item) {
                    $product = $products->get($item['product_id']);

                    if ($product && $item['quantity'] > $product->stock_on_hand) {
                        $validator->errors()->add(
                            "items.$index.quantity",
                            "Only {$product->stock_on_hand} unit(s) of {$product->name} ({$product->code}) are in stock."
                        );
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Customer name is required.',
            'customer_email.required' => 'Customer email is required.',
            'customer_email.email' => 'Customer email must be a valid email address.',
            'items.required' => 'An order must contain at least one item.',
            'items.min' => 'An order must contain at least one item.',
            'items.*.product_id.required' => 'Each item must have a product.',
            'items.*.product_id.exists' => 'The selected product does not exist.',
            'items.*.product_id.distinct' => 'The same product is listed more than once; combine it into one line.',
            'items.*.quantity.required' => 'Each item must have a quantity.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'customer name',
            'customer_email' => 'customer email',
            'items.*.product_id' => 'product',
            'items.*.quantity' => 'quantity',
        ];
    }
}
