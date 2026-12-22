<?php

namespace App\Modules\Chat\Http\Requests;

use App\Modules\Chat\Enums\ConversationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateConversationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        // Form mahasiswa memakai satu pilihan dosen (nilai tunggal) → dijadikan array.
        if ($this->has('participant_ids') && ! is_array($this->input('participant_ids'))) {
            $this->merge(['participant_ids' => [$this->input('participant_ids')]]);
        }
    }

    public function rules(): array
    {
        return [
            // Mahasiswa hanya dapat memulai percakapan Bimbingan (dengan dosen).
            'type' => ['required', Rule::enum(ConversationType::class), Rule::when($this->user()?->isMahasiswa(), [Rule::in([ConversationType::Bimbingan->value])])],
            'participant_ids' => ['required', 'array', 'min:1', 'max:20'],
            'participant_ids.*' => ['integer', 'distinct', 'exists:users,id', Rule::notIn([$this->user()?->id])],
            'title' => ['nullable', 'string', 'max:150', 'required_if:is_group,1'],
            'is_group' => ['boolean'],
            'context_type' => ['nullable', 'in:achievement,pkm_submission', 'required_with:context_id'],
            'context_id' => ['nullable', 'integer', 'required_with:context_type'],
            'body' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
