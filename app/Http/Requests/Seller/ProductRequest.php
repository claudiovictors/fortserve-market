<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSeller() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'min:20'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'max:999999999', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'compare_price.gt' => 'O preço antigo deve ser superior ao preço actual.',
            'description.min' => 'A descrição deve ter pelo menos 20 caracteres.',
            'images.max' => 'Podes carregar no máximo 6 imagens.',
            'images.*.max' => 'Cada imagem não pode exceder 4 MB.',
        ];
    }
}
