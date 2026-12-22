<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavePkmPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'open_at' => ['required', 'date'],
            'close_at' => ['required', 'date', 'after:open_at'],
            'is_active' => ['boolean'],
        ];
    }
}
