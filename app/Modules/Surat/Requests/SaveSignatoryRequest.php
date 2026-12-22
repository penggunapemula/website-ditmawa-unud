<?php

namespace App\Modules\Surat\Requests;

use App\Enums\UserRole;
use App\Modules\Surat\Enums\StepActor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveSignatoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            // Hanya akun Dosen aktif yang dapat ditugaskan sebagai penandatangan.
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', UserRole::Dosen->value)->where('is_active', true)],
            'actor' => ['required', Rule::in([StepActor::ProdiSign->value, StepActor::DekanatSign->value])],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'letter_type_id' => ['nullable', 'exists:letter_types,id'],
            'position_title' => ['required', 'string', 'max:200'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'is_active' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            $isProdi = $this->input('actor') === StepActor::ProdiSign->value;
            if ($isProdi && ! $this->filled('study_program_id')) {
                $v->errors()->add('study_program_id', 'Program studi wajib dipilih untuk penandatangan tingkat Prodi.');
            }
            if (! $isProdi && ! $this->filled('faculty_id')) {
                $v->errors()->add('faculty_id', 'Fakultas wajib dipilih untuk penandatangan tingkat Dekanat.');
            }
        }];
    }

    /** @return array<string,mixed> */
    public function assignmentData(): array
    {
        $data = $this->safe()->only(['user_id', 'actor', 'letter_type_id', 'position_title', 'valid_from', 'valid_until']);
        $isProdi = $this->input('actor') === StepActor::ProdiSign->value;
        $data['study_program_id'] = $isProdi ? $this->input('study_program_id') : null;
        $data['faculty_id'] = $isProdi ? null : $this->input('faculty_id');
        $data['is_active'] = $this->boolean('is_active', true);
        $data['assigned_by'] = $this->user()->id;

        return $data;
    }
}
