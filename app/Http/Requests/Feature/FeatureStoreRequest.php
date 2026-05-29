<?php

namespace App\Http\Requests\Feature;

use Illuminate\Foundation\Http\FormRequest;

class FeatureStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true; // authorize all for now
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'desc'  => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title is required.',
            'desc.required'  => 'Description is required.',
            'image.image'    => 'The file must be an image.',
            'image.mimes'    => 'Only jpg, jpeg, png, webp, svg files are allowed.',
            'image.max'      => 'Maximum file size is 2MB.',
        ];
    }
}
