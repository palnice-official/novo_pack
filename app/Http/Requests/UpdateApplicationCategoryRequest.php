<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_of_application' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z\- ]+$/',
            ],
            'point1' => 'nullable|string|max:255',
            'point2' => 'nullable|string|max:255',
            'point3' => 'nullable|string|max:255',
            'point4' => 'nullable|string|max:255',
            'point5' => 'nullable|string|max:255',
            'point6' => 'nullable|string|max:255',
            'point7' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name_of_application.regex' => 'The name may only contain letters, spaces, and hyphens.',
        ];
    }
}
