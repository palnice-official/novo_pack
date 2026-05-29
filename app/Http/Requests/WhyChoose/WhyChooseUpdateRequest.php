<?php

namespace App\Http\Requests\WhyChoose;

use Illuminate\Foundation\Http\FormRequest;

class WhyChooseUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title is required.',
            'description.required' => 'Description is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Allowed image formats: jpg, jpeg, png, webp, svg.',
        ];
    }
}
