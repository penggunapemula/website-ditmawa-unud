<?php

namespace App\Modules\Prestasi\Http\Requests;

use App\Enums\ReviewDecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::enum(ReviewDecision::class)],
            'notes' => ['nullable', 'string', 'max:3000', 'required_unless:decision,'.ReviewDecision::Approved->value],
        ];
    }

    public function decision(): ReviewDecision
    {
        return ReviewDecision::from($this->validated('decision'));
    }
}
