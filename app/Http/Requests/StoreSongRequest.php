<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
            'title.required' => 'Please enter the song title.',
            'title.max' => 'The song title cannot exceed 255 characters.',
            'artist.max' => 'The artist name cannot exceed 255 characters.',

            'audio_file.required' => 'Please select an MP3 audio file.',
            'audio_file.file' => 'The selected file could not be uploaded. Please try again.',
            'audio_file.extensions' => 'Unsupported file format. Please upload an MP3 file only.',
            'audio_file.mimetypes' => 'Invalid audio format. The file must be a valid MP3 audio file.',
            'audio_file.max' => 'The MP3 file is too large. Maximum allowed size is 20 MB.',
            'audio_file.uploaded' => 'The upload failed or the file is too large. Maximum allowed size is 20 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'audio_file' => 'MP3 audio file',
        ];
    }
}
