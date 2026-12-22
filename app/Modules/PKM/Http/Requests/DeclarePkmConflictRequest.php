<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeclarePkmConflictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'has_conflict' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000', 'required_if:has_conflict,1'],
        ];
    }
}
