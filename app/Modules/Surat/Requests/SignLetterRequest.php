<?php

namespace App\Modules\Surat\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'expected_step' => ['required', 'integer', 'min:1'],
            'password' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:1000'],
            'confirm' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['confirm.accepted' => 'Centang pernyataan bahwa Anda telah memeriksa isi surat.'];
    }
}
