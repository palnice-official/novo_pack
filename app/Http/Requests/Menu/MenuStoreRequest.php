<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class MenuStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // You can add your auth logic here if needed
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'page_name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug',
            'banner_image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:500',
            'meta_canonical' => 'nullable|url|max:255',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'banner_image.required' => 'Banner image is required.',
            'banner_image.image' => 'The file must be an image.',
            'banner_image.mimes' => 'Banner image must be a file of type: jpg, jpeg, png, webp, svg.',
            'banner_image.max' => 'Banner image must not exceed 2MB.',
            'alt_tag.required' => 'Alt tag is required.',
            'alt_tag.regex' => 'Alt tag must contain only letters and spaces.',
            'alt_tag.max' => 'Alt tag must not exceed 100 characters.',
            'slug.unique' => 'This slug already exists.',
        ];
    }
}
