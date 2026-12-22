<?php

namespace App\Modules\PKM\Http\Requests;

class UpdatePkmSubmissionRequest extends StorePkmSubmissionRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'change_note' => ['required', 'string', 'max:1000'],
        ];
    }
}
