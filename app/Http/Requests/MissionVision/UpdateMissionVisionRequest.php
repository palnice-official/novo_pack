<?php

namespace App\Http\Requests\MissionVision;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMissionVisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all users; adjust if needed
    }

    public function rules(): array
    {
        return [
            // Mission
            'mission_title' => ['required','regex:/^[a-zA-Z\s\.\-]+$/','max:255'],
            'mission_description' => ['required','string','min:10'],
            'mission_image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],
            'mission_image_alt_tag' => ['nullable','string','max:255'],

            // Vision
            'vission_title' => ['required','regex:/^[a-zA-Z\s\.\-]+$/','max:255'],
            'vission_description' => ['required','string','min:10'],
            'vission_image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],
            'vission_image_alt_tag' => ['nullable','string','max:255'],

            // Core
            'core_title' => ['required','regex:/^[a-zA-Z\s\.\-]+$/','max:255'],
            'core_description' => ['required','string','min:10'],
            'core_image' => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:2048'],
            'core_image_alt_tag' => ['nullable','string','max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            // Mission
            'mission_title.required' => 'Mission title is required.',
            'mission_title.regex' => 'Mission title can only contain letters and basic punctuation.',
            'mission_title.max' => 'Mission title cannot exceed 255 characters.',
            'mission_description.required' => 'Mission description is required.',
            'mission_description.min' => 'Mission description must be at least 10 characters.',
            'mission_image.image' => 'Mission image must be a valid image.',
            'mission_image.mimes' => 'Mission image must be jpg, jpeg, png, webp, or svg.',
            'mission_image.max' => 'Mission image cannot exceed 2MB.',
            'mission_image_alt_tag.max' => 'Mission alt tag cannot exceed 255 characters.',

            // Vision
            'vission_title.required' => 'Vision title is required.',
            'vission_title.regex' => 'Vision title can only contain letters and basic punctuation.',
            'vission_title.max' => 'Vision title cannot exceed 255 characters.',
            'vission_description.required' => 'Vision description is required.',
            'vission_description.min' => 'Vision description must be at least 10 characters.',
            'vission_image.image' => 'Vision image must be a valid image.',
            'vission_image.mimes' => 'Vision image must be jpg, jpeg, png, webp, or svg.',
            'vission_image.max' => 'Vision image cannot exceed 2MB.',
            'vission_image_alt_tag.max' => 'Vision alt tag cannot exceed 255 characters.',

            // Core
            'core_title.required' => 'Core title is required.',
            'core_title.regex' => 'Core title can only contain letters and basic punctuation.',
            'core_title.max' => 'Core title cannot exceed 255 characters.',
            'core_description.required' => 'Core description is required.',
            'core_description.min' => 'Core description must be at least 10 characters.',
            'core_image.image' => 'Core image must be a valid image.',
            'core_image.mimes' => 'Core image must be jpg, jpeg, png, webp, or svg.',
            'core_image.max' => 'Core image cannot exceed 2MB.',
            'core_image_alt_tag.max' => 'Core alt tag cannot exceed 255 characters.',
        ];
    }
}
