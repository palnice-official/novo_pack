<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|regex:/^[A-Za-z\s\.,!\-]{1,100}$/|max:100',
            'slug' => 'required|string|max:100|unique:blogs,slug',
            'short_description' => 'required|string|min:30|max:300|regex:/^[A-Za-z\s\.,!\-]+$/',
            'long_description' => 'required|string|min:100|max:2000|regex:/^[A-Za-z\s\.,!\-]+$/',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag' => 'required|string|max:255',
            'banner_image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'banner_alt_tag' => 'required|string|max:255',
            'posted_by' => 'required|string|regex:/^[A-Za-z\s]+$/|max:50',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keyword' => 'nullable|string|max:100',
            'meta_canonical' => 'nullable|url|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'title.regex' => 'Title must contain only alphabetic characters and basic punctuation (e.g., .,!, -).',
            'title.max' => 'Title must not exceed 100 characters.',
            'slug.required' => 'Slug is required.',
            // 'slug.regex' => 'Slug must be lowercase, hyphenated, and alphanumeric only.',
            'slug.unique' => 'This slug is already taken.',
            'short_description.required' => 'Short description is required.',
            'short_description.min' => 'Short description must be at least 30 characters.',
            'short_description.max' => 'Short description must not exceed 300 characters.',
            'short_description.regex' => 'Short description must contain only alphabetic characters and basic punctuation.',
            'long_description.required' => 'Long description is required.',
            'long_description.min' => 'Long description must be at least 100 characters.',
            'long_description.max' => 'Long description must not exceed 2000 characters.',
            'long_description.regex' => 'Long description must contain only alphabetic characters and basic punctuation.',
            'image.required' => 'Image is required.',
            'image.image' => 'Only image files are allowed.',
            'image.mimes' => 'Image must be a .jpg, .jpeg, .png, .webp, or .svg file.',
            'image.max' => 'Image must not exceed 2MB.',
            'banner_image.required' => 'Banner image is required.',
            'banner_image.image' => 'Only image files are allowed.',
            'banner_image.mimes' => 'Banner image must be a .jpg, .jpeg, .png, .webp, or .svg file.',
            'banner_image.max' => 'Banner image must not exceed 2MB.',
            'alt_tag.required' => 'Alt tag is required.',
            'banner_alt_tag.required' => 'Banner alt tag is required.',
            'posted_by.required' => 'Posted by is required.',
            'posted_by.regex' => 'Posted by must contain only alphabetic characters.',
            'posted_by.max' => 'Posted by must not exceed 50 characters.',
            'meta_title.max' => 'Meta title must not exceed 60 characters.',
            'meta_description.max' => 'Meta description must not exceed 160 characters.',
            'meta_keyword.max' => 'Meta keyword must not exceed 100 characters.',
            'meta_canonical.url' => 'Meta canonical must be a valid URL.',
        ];
    }
}