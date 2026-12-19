<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'subject' => ['required', 'string', 'min:3', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name should be at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please provide a valid email address.',
            'subject.required' => 'Please add a short subject for your message.',
            'subject.min' => 'Please enter a subject of at least 3 characters.',
            'message.required' => 'Please write a message before sending.',
            'message.min' => 'Please share a bit more detail (at least 10 characters).',
            'website.max' => 'Unable to process this submission.',
        ];
    }

    /**
     * Detect whether the hidden honeypot field was filled by an automated bot.
     */
    public function triggeredHoneypot(): bool
    {
        $value = $this->input('website');

        return is_string($value) && trim($value) !== '';
    }
}
