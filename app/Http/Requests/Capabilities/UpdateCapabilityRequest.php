<?php

namespace App\Http\Requests\Capabilities;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCapabilityRequest extends FormRequest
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
            'cap_title' => 'required|string|regex:/^[a-zA-Z\s.,!?\'"-]+$/|max:100',
            'cap_desc' => 'required|string|min:30',
            'cap_img' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048|dimensions:min_width=1093,min_height=456',
            'cap_img_alt' => 'required|string|max:255',
            'cap_point_title' => 'nullable|string|max:255',
            'cap_point1' => 'nullable|string|max:255',
            'cap_point2' => 'nullable|string|max:255',
            'cap_point3' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'cap_title.regex' => 'Title must contain only alphabetic characters and basic punctuation (.,!?\'"-).',
            'cap_desc.min' => 'Description must be at least 30 characters.',
            'cap_img.dimensions' => 'Image dimensions must be at least 1093x456 pixels.',
            'cap_img.mimes' => 'Only .jpg, .jpeg, .png, .webp, and .svg files are allowed.',
            'cap_img.max' => 'Image size must not exceed 2MB.',
        ];
    }
}
