<?php

namespace App\Http\Requests\Clients;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'name' => 'required|string|max:255',
            'alt_tag' => 'required|string|max:255',
            'image' => 'required|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            // 'name.required' => 'Client name is required.',
            'alt_tag.required' => 'Alt tag is required.',
            'image.required' => 'Please upload an image.',
            'image.mimes' => 'Only JPG, JPEG, PNG, WEBP, or SVG images are allowed.',
            'image.max' => 'Image size must not exceed 2MB.',
        ];
    }
}
