<?php

namespace App\Http\Requests\About;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            
            // Strict image validation
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'signature' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            
            'alt_tag' => 'nullable|string|max:255',
            'alt_tag1' => 'nullable|string|max:255',
            'signature_alt_tag' => 'nullable|string|max:255',
            
            // Owner fields: Only alphabets, dots (.), hyphens (-), and spaces
            'owner_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\-]+$/'],
            'owner_designation' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Image must be a file of type: jpg, jpeg, png, webp, svg.',
            'image.max' => 'Image size must not exceed 2MB.',
            
            'image1.image' => 'The file must be an image.',
            'image1.mimes' => 'Image1 must be a file of type: jpg, jpeg, png, webp, svg.',
            'image1.max' => 'Image1 size must not exceed 2MB.',
            
            'signature.image' => 'The file must be an image.',
            'signature.mimes' => 'Signature must be a file of type: jpg, jpeg, png, webp, svg.',
            'signature.max' => 'Signature size must not exceed 2MB.',
            
            'description.required' => 'Description is required.',
             
            'owner_name.required' => 'Owner Name is required.',
            'owner_name.regex' => 'Owner Name may only contain alphabets, dots (.), and hyphens (-).',
            'owner_name.max' => 'Owner Name must not exceed 255 characters.',
            
            'owner_designation.required' => 'Owner Designation is required.',
            'owner_designation.regex' => 'Owner Designation may only contain alphabets, dots (.), and hyphens (-).',
            'owner_designation.max' => 'Owner Designation must not exceed 255 characters.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'owner_name' => 'Owner Name',
            'owner_designation' => 'Owner Designation',
        ];
    }
}