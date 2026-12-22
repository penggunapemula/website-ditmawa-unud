<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordPkmNationalResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'funded' => ['required', 'boolean'],
            'result_announcement_date' => ['required', 'date'],
            'evidence' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }
}
