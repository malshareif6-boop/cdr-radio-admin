<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSongRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'audio_file' => [
                'required',
                'file',
                'extensions:mp3',
                'mimetypes:audio/mpeg',
                'max:20480',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'audio_file.uploaded' =>
            'The uploaded file is too large. Maximum allowed size is 20 MB.',
        ];
    }
}
