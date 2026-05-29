<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class StaticSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meta_title' => [
                'required',
                'string',
                'max:255',
                'regex:/[A-Za-z]/', // must contain at least one letter
            ],
            'meta_description' => [
                'required',
                'string',
                'max:500',
                'regex:/[A-Za-z]/', // prevent numeric-only
            ],
            'meta_keyword' => [
                'required',
                'string',
                'max:500',
                'regex:/[A-Za-z]/', // prevent numeric-only
            ],
            'meta_canonical' => [
                'required',
                'regex:/^https:\/\/[a-zA-Z0-9\-\.]+\.[a-z]{2,}(\/.*)?$/', // must start with https://
                'max:255',
            ],
            'ogimage' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'meta_title.required' => 'Meta Title is required.',
            'meta_title.regex' => 'Meta Title must contain alphabetic characters.',
            'meta_description.required' => 'Meta Description is required.',
            'meta_description.regex' => 'Meta Description must contain alphabetic characters.',
            'meta_keyword.required' => 'Meta Keywords are required.',
            'meta_keyword.regex' => 'Meta Keywords must contain alphabetic characters.',
            'meta_canonical.required' => 'Canonical URL is required.',
            'meta_canonical.regex' => 'Canonical URL must start with https:// and be valid.',
            'ogimage.image' => 'OG Image must be an image file.',
            'ogimage.mimes' => 'OG Image must be of type: jpg, jpeg, png, webp, svg.',
            'ogimage.max' => 'OG Image size must not exceed 2MB.',
        ];
    }
}
