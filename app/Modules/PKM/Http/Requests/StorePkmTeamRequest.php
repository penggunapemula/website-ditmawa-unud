<?php

namespace App\Modules\PKM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Services\SupervisorEligibility;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePkmTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMahasiswa() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'period_id' => ['required', 'exists:pkm_periods,id'],
            'scheme_id' => ['required', Rule::exists('pkm_schemes', 'id')->where('is_active', true)],
            'supervisor_id' => ['required', Rule::exists('users', 'id')->where('role', 'dosen')],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => [Rule::exists('users', 'id')->where('role', 'mahasiswa'), 'distinct', Rule::notIn([$this->user()?->id])],
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            if ($v->errors()->hasAny(['scheme_id', 'supervisor_id'])) {
                return;
            }
            $scheme = PkmScheme::find($this->scheme_id);
            $lecturer = User::find($this->supervisor_id);
            if ($scheme && $lecturer && ! app(SupervisorEligibility::class)->isEligible($lecturer, $scheme, $this->user())) {
                $v->errors()->add('supervisor_id', "Dosen ini tidak membimbing skema {$scheme->code} atau bukan dosen di fakultas Anda. Pilih dosen dari daftar yang tersedia.");
            }
        }];
    }

    public function messages(): array
    {
        return ['supervisor_id.required' => 'Pilih dosen pembimbing sesuai skema PKM.'];
    }
}
