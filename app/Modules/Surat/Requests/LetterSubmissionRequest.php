<?php

namespace App\Modules\Surat\Requests;

use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi pengajuan (baru atau revisi). Aturan untuk formulir tambahan dan dokumen persyaratan
 * dibentuk dinamis dari jenis surat; mahasiswa tidak dapat mengirim jika persyaratan wajib belum lengkap.
 */
class LetterSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMahasiswa() ?? false;
    }

    public function letterType(): ?LetterType
    {
        $submission = $this->route('submission');
        if ($submission instanceof LetterSubmission) {
            return $submission->letterType;
        }

        return LetterType::active()->find($this->input('letter_type_id'));
    }

    public function rules(): array
    {
        $type = $this->letterType();
        $submission = $this->route('submission');
        $max = config('surat.uploads.max_kb');
        $mimes = implode(',', config('surat.uploads.mimes'));

        $rules = [
            'letter_type_id' => $submission ? ['nullable'] : ['required', Rule::exists('letter_types', 'id')->where('is_active', true)],
            'purpose' => ['required', 'string', 'max:200'],
            'necessity' => ['required', 'string', 'max:2000'],
            'addressed_to' => ['required', 'string', 'max:200'],
            'submission_date' => ['required', 'date', 'before_or_equal:today'],
            'additional_info' => ['nullable', 'string', 'max:2000'],
            'form' => ['nullable', 'array'],
        ];

        foreach ($type?->extraFields() ?? [] as $field) {
            $key = 'form.'.$field['key'];
            $base = ($field['required'] ?? false) ? ['required'] : ['nullable'];
            $rules[$key] = match ($field['type'] ?? 'text') {
                'date' => [...$base, 'date'],
                'number' => [...$base, 'numeric'],
                'textarea' => [...$base, 'string', 'max:2000'],
                'select' => [...$base, Rule::in($field['options'] ?? [])],
                default => [...$base, 'string', 'max:255'],
            };
        }

        foreach ($type?->requiredDocuments() ?? [] as $doc) {
            $key = 'documents.'.$doc['key'];
            // Pada revisi, dokumen lama yang sudah ada tidak wajib diunggah ulang.
            $hasExisting = $submission && $submission->documents()->where('requirement_key', $doc['key'])->exists();
            $rules[$key] = [($doc['required'] ?? false) && ! $hasExisting ? 'required' : 'nullable', 'file', "mimes:{$mimes}", "max:{$max}"];
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attrs = [
            'purpose' => 'tujuan pembuatan surat', 'necessity' => 'keperluan surat', 'addressed_to' => 'ditujukan kepada',
            'submission_date' => 'tanggal pengajuan', 'letter_type_id' => 'jenis surat',
        ];
        foreach ($this->letterType()?->extraFields() ?? [] as $f) {
            $attrs['form.'.$f['key']] = mb_strtolower($f['label']);
        }
        foreach ($this->letterType()?->requiredDocuments() ?? [] as $d) {
            $attrs['documents.'.$d['key']] = mb_strtolower($d['label']);
        }

        return $attrs;
    }

    /** @return array<string,\Illuminate\Http\UploadedFile> */
    public function uploads(): array
    {
        return array_filter($this->file('documents', []) ?? []);
    }
}
