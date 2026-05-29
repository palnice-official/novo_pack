<?php

namespace App\Http\Requests\Counter;

use Illuminate\Foundation\Http\FormRequest;

class CounterStoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'number' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag' => 'required|string|max:255',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.max' => 'The title must not exceed 255 characters.',
            'number.required' => 'The number field is required.',
            'number.numeric' => 'The number must be a valid numeric value.',
            'image.required' => 'Please upload an icon image.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be in jpg, jpeg, png, webp, or svg format.',
            'image.max' => 'The image size must not exceed 2MB.',
            'alt_tag.required' => 'The alt tag field is required.',
            'alt_tag.max' => 'The alt tag must not exceed 255 characters.',
        ];
    }
}