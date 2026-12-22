<?php

namespace App\Modules\Surat\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Aksi petugas/pejabat: meneruskan, meminta revisi, menolak. Catatan wajib untuk revisi/tolak. */
class ProcessLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $noteRequired = in_array($this->route()->getActionMethod(), ['revise', 'reject'], true);

        return [
            'expected_step' => ['required', 'integer', 'min:1'],
            'note' => [$noteRequired ? 'required' : 'nullable', 'string', $noteRequired ? 'min:5' : 'max:1000', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return ['note.required' => 'Catatan wajib diisi agar mahasiswa memahami alasannya.'];
    }
}
