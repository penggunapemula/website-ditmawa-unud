<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePkmSchemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'unique:pkm_schemes,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'min_members' => ['required', 'integer', 'min:1', 'max:10'],
            'max_members' => ['required', 'integer', 'gte:min_members', 'max:10'],
        ];
    }
}
