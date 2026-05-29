<?php

namespace App\Http\Requests\Header;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Phone: Only numeric, exactly 10 digits, starting with 7,8,9
            'phone' => ['required', 'regex:/^[789]\d{9}$/'],

            // Email: Standard format
            'email' => [
                'required',
                'string',
                'email:rfc,dns',  // Validates RFC format and DNS records
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', // Additional format check
            ],

            // Image upload: jpg, jpeg, png, webp, svg, max 2MB
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',

            // Icon upload: jpg, jpeg, png, webp, svg, max 2MB
            'icon' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:2048',

            // Alt tags: required if respective image/icon is uploaded, alphabetic only, max 100 chars
            'image_alt_tag' => ['required_with:image', 'regex:/^[A-Za-z ]+$/', 'max:100'],
            'icon_alt_tag' => ['required_with:icon', 'regex:/^[A-Za-z ]+$/', 'max:100'],

            // Meta fields
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_canonical' => 'nullable|url|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone must be 10 digits starting with 7, 8, or 9.',
             'email.required' => 'Email address is required.',
            'email.string' => 'Email must be a valid string.',
            'email.email' => 'Please enter a valid email address (e.g., example@domain.com).',
            'email.max' => 'Email address cannot exceed 255 characters.',
            'email.regex' => 'Email format is invalid. Please use a proper email format.',
            'image.file' => 'Logo must be a valid file.',
            'image.mimes' => 'Logo must be a file of type: jpg, jpeg, png, webp, svg.',
            'image.max' => 'Logo size must not exceed 2MB.',
            'icon.file' => 'Icon must be a valid file.',
            'icon.mimes' => 'Icon must be a file of type: jpg, jpeg, png, webp, svg.',
            'icon.max' => 'Icon size must not exceed 2MB.',
            'image_alt_tag.required_with' => 'Logo Alt Tag is required when uploading a logo.',
            'image_alt_tag.regex' => 'Logo Alt Tag can only contain letters and spaces.',
            'image_alt_tag.max' => 'Logo Alt Tag cannot exceed 100 characters.',
            'icon_alt_tag.required_with' => 'Icon Alt Tag is required when uploading an icon.',
            'icon_alt_tag.regex' => 'Icon Alt Tag can only contain letters and spaces.',
            'icon_alt_tag.max' => 'Icon Alt Tag cannot exceed 100 characters.',
            'meta_canonical.url' => 'Meta Canonical must be a valid URL.',
        ];
    }
}
