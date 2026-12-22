<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignPkmReviewerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['reviewer_id' => ['required', 'integer', 'exists:users,id']];
    }
}
