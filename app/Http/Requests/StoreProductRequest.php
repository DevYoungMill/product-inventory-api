<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Product display name.',
                'example' => 'Ergonomic Office Chair',
            ],
            'description' => [
                'description' => 'Detailed product description.',
                'example' => 'Adjustable chair with breathable mesh and lumbar support.',
            ],
            'price' => [
                'description' => 'Selling price. Must be zero or greater.',
                'example' => 349.99,
            ],
            'stock' => [
                'description' => 'Available inventory count. Must be zero or greater.',
                'example' => 42,
            ],
        ];
    }
}
