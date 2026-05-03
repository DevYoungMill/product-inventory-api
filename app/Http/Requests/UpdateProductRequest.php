<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Product display name.',
                'example' => 'Ergonomic Office Chair Pro',
            ],
            'description' => [
                'description' => 'Detailed product description.',
                'example' => 'Updated model with reinforced frame and improved lumbar support.',
            ],
            'price' => [
                'description' => 'Selling price. Must be zero or greater.',
                'example' => 399.99,
            ],
            'stock' => [
                'description' => 'Available inventory count. Must be zero or greater.',
                'example' => 36,
            ],
        ];
    }
}
