<?php
namespace App\Http\Requests\Banner;
use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'title'         => 'required|string|max:255',
            'subtitle'      => 'required|string|max:255',
            'description'   => 'required|string|max:255',
            'banner_image'  => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag'       => 'nullable|string|max:255',
        ];
    }
    
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'subtitle.required' => 'The subtitle field is required.',
            'description.required' => 'The description field is required.',
            'banner_image.required' => 'Please upload a banner image.',
            'banner_image.image' => 'The uploaded file must be an image.',
            'banner_image.mimes' => 'Allowed formats: JPG, JPEG, PNG, WEBP, SVG.',
        ];
    }
}