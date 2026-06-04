<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'          => 'required|in:inbound,outbound,adjustment',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'customer_id'   => 'nullable|exists:customers,id',
            'notes'         => 'nullable|string|max:1000',
            'items'         => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.unit_price'   => 'required|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->type === 'outbound') {
                foreach ($this->items as $index => $item) {
                    $product = DB::table('products')->where('id', $item['product_id'])->first();
                    if ($product && $product->current_stock < $item['quantity']) {
                        $validator->errors()->add(
                            "items.{$index}.quantity",
                            "Insufficient stock for {$product->name}. Available: {$product->current_stock}"
                        );
                    }
                }
            }
        });
    }
}
