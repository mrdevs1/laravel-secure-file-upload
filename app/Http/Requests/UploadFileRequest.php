
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UploadFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                File::types([
                    'pdf',
                    'jpg',
                    'jpeg',
                    'png',
                ])->max(5 * 1024),
                'extensions:pdf,jpg,jpeg,png',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please select a file.',
            'file.extensions' =>
                'Only PDF, JPG, JPEG, and PNG files are allowed.',
        ];
    }
}
