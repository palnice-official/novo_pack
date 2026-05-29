<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|regex:/^[A-Za-z\s\-\']{1,100}$/',
            'slug' => 'required|string|unique:products,slug,' . $this->route('id'),
            'description' => 'required|string',
            'long_desc' => 'required|string',
            'image.*' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
            'meta_canonical' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Product name must contain only alphabetic characters, spaces, hyphens, or apostrophes.',
            'image.*.mimes' => 'Only .jpg, .jpeg, .png, .webp, or .svg files are allowed.',
            'image.*.max' => 'Each image must not exceed 2MB.',
        ];
    }
}