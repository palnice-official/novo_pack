<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InquiryStoreRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[a-zA-Z\s\.\-\']+$/',
                'not_regex:/^\s+$/',
            ],
            'phone' => [
                'required',
                'digits:10',
                'regex:/^[6-9]\d{9}$/',
                'not_regex:/^(\d)\1{9}$/',
                'not_regex:/^(0123456789|1234567890|9876543210)$/',
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:100',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ],
            'address' => [
                'required',
                'string',
                'min:10',
                'max:200',
                'regex:/^(?=.*[a-zA-Z]).*$/',
                'not_regex:/^\s+$/',
            ],
            'message' => [
                'nullable',
                'string',
                'min:10',
                'max:1000',
                'regex:/^(?=.*[a-zA-Z]).*$/',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name cannot exceed 50 characters.',
            'name.regex' => 'Name should only contain letters, spaces, and basic punctuation.',
            'name.not_regex' => 'Name cannot be only whitespace.',
            
            'phone.required' => 'Please enter your phone number.',
            'phone.digits' => 'Phone number must be exactly 10 digits.',
            'phone.regex' => 'Phone number must start with 6, 7, 8, or 9.',
            'phone.not_regex' => 'Invalid phone number pattern (repeated or sequential digits not allowed).',
            
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email cannot exceed 100 characters.',
            'email.regex' => 'Email format is invalid.',
            
            'address.required' => 'Please enter your address.',
            'address.min' => 'Address must be at least 10 characters long.',
            'address.max' => 'Address cannot exceed 200 characters.',
            'address.regex' => 'Address must contain meaningful text.',
            'address.not_regex' => 'Address cannot be only whitespace.',
            
            'message.min' => 'Message must be at least 10 characters long.',
            'message.max' => 'Message cannot exceed 1000 characters.',
            'message.regex' => 'Message must contain meaningful text.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->name ? trim($this->name) : null,
            'phone' => $this->phone ? preg_replace('/[^0-9]/', '', $this->phone) : null,
            'email' => $this->email ? strtolower(trim($this->email)) : null,
            'address' => $this->address ? trim($this->address) : null,
            'message' => $this->message ? trim($this->message) : null,
        ]);
    }

    /**
     * Get sanitized data after validation
     */
    public function sanitized(): array
    {
        $validated = $this->validated();
        
        return [
            'name' => strip_tags($validated['name']),
            'phone' => $validated['phone'],
            'email' => filter_var($validated['email'], FILTER_SANITIZE_EMAIL),
            'address' => strip_tags($validated['address']),
            'message' => isset($validated['message']) ? strip_tags($validated['message']) : '',
        ];
    }
}