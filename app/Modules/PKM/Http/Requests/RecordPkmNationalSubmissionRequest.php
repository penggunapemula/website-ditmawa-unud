<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordPkmNationalSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'external_system' => ['required', 'string', 'max:100'],
            'external_reference' => ['required', 'string', 'max:120'],
            'submitted_at' => ['required', 'date'],
            'evidence' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }
}
