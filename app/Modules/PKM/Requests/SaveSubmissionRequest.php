<?php

namespace App\Modules\PKM\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveSubmissionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255', 'abstract' => 'nullable|string|max:5000',
            'team_name' => 'required|string|max:150', 'scheme_id' => 'required|exists:pkm_schemes,id', 'period_id' => 'required|exists:pkm_periods,id',
            'leader_name' => 'required|string|max:150', 'leader_nim' => 'nullable|string|max:30', 'faculty' => 'nullable|string|max:100',
            'member_names' => 'nullable|string|max:2000', 'supervisor_name' => 'nullable|string|max:150',
        ];
    }
}
