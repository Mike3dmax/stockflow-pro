<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|max:50|unique:products,sku,' . $productId,
            'barcode'       => 'nullable|string|max:100|unique:products,barcode,' . $productId,
            'description'   => 'nullable|string',
            'unit'          => 'required|string|max:20',
            'price'         => 'required|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
            'image_path'    => 'nullable|string',
        ];
    }
}
