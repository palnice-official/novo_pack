<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_name' => ['required','regex:/^[a-zA-Z\s\.\-]+$/','max:255'],
            'description' => ['required','string','min:10'],
            'slug' => ['required','string','max:255'],

            'image' => ['required','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],
            'icon' => ['required','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],

            'alt_tag' => ['required','string','max:255'],
            'icon_alt_tag' => ['required','string','max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_name.required' => 'Category Name is required.',
            'category_name.regex' => 'Category Name can only contain letters and basic punctuation.',
            'description.required' => 'Description is required.',
            'description.min' => 'Description must be at least 10 characters.',
            'slug.required' => 'Slug is required.',
            'image.required' => 'Category image is required.',
            'image.image' => 'Image must be a valid image file.',
            'image.mimes' => 'Image must be jpg, jpeg, png, webp, or svg.',
            'icon.required' => 'Category icon is required.',
            'icon.image' => 'Icon must be a valid image file.',
            'icon.mimes' => 'Icon must be jpg, jpeg, png, webp, or svg.',
            'alt_tag.required' => 'Alt tag is required.',
            'icon_alt_tag.required' => 'Icon alt tag is required.',
        ];
    }
}
