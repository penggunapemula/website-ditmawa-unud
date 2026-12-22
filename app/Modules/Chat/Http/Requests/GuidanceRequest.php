<?php

namespace App\Modules\Chat\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi pengajuan jadwal (mahasiswa) dan keputusan/penyelesaian (dosen) — dibedakan oleh nama aksi route. */
class GuidanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return match ($this->route()->getActionMethod()) {
            'store' => [
                'lecturer_id' => ['required', Rule::exists('users', 'id')->where('role', 'dosen')],
                'pkm_team_id' => ['nullable', 'exists:pkm_teams,id'],
                'topic' => ['required', 'string', 'max:200'],
                'agenda' => ['nullable', 'string', 'max:2000'],
                'mode' => ['required', 'in:offline,online'],
                'location' => ['nullable', 'string', 'max:200'],
                'proposed_at' => ['required', 'date', 'after:now'],
            ],
            'accept' => [
                'scheduled_at' => ['nullable', 'date', 'after:now'],
                'location' => ['nullable', 'string', 'max:200'],
                'note' => ['nullable', 'string', 'max:1000'],
            ],
            'reject' => ['note' => ['required', 'string', 'min:5', 'max:1000']],
            'complete' => [
                'result_notes' => ['required', 'string', 'min:10', 'max:4000'],
                'next_steps' => ['nullable', 'string', 'max:2000'],
            ],
            default => ['note' => ['nullable', 'string', 'max:1000']],
        };
    }

    public function attributes(): array
    {
        return ['topic' => 'topik bimbingan', 'proposed_at' => 'waktu usulan', 'lecturer_id' => 'dosen', 'result_notes' => 'hasil bimbingan', 'note' => 'catatan', 'scheduled_at' => 'jadwal'];
    }
}
