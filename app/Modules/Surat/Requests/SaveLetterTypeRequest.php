<?php

namespace App\Modules\Surat\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveLetterTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('type')?->id;

        return [
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('letter_types', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'default_destination' => ['nullable', 'string', 'max:200'],
            'letter_template_id' => ['nullable', 'exists:letter_templates,id'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'documents' => ['nullable', 'array', 'max:15'],
            'documents.*.label' => ['nullable', 'string', 'max:150'],
            'documents.*.required' => ['nullable', 'boolean'],
            'fields' => ['nullable', 'array', 'max:15'],
            'fields.*.label' => ['nullable', 'string', 'max:150'],
            'fields.*.type' => ['nullable', Rule::in(['text', 'textarea', 'date', 'number', 'select'])],
            'fields.*.required' => ['nullable', 'boolean'],
            'fields.*.options' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** Normalisasi baris dinamis menjadi struktur JSON dengan key stabil. @return array<string,mixed> */
    public function typeData(): array
    {
        $data = $this->safe()->only(['code', 'name', 'description', 'requirements', 'default_destination', 'letter_template_id', 'sort_order']);
        $data['code'] = strtoupper($data['code']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $this->boolean('is_active');
        $data['required_documents'] = collect($this->input('documents', []))->filter(fn ($d) => filled($d['label'] ?? null))
            ->values()->map(fn ($d) => ['key' => \Illuminate\Support\Str::slug($d['label'], '_'), 'label' => $d['label'], 'required' => ! empty($d['required'])])->all();
        $data['extra_fields'] = collect($this->input('fields', []))->filter(fn ($f) => filled($f['label'] ?? null))
            ->values()->map(function ($f) {
                $field = ['key' => \Illuminate\Support\Str::slug($f['label'], '_'), 'label' => $f['label'], 'type' => $f['type'] ?? 'text', 'required' => ! empty($f['required'])];
                if (($f['type'] ?? '') === 'select') {
                    $field['options'] = array_values(array_filter(array_map('trim', explode(',', (string) ($f['options'] ?? '')))));
                }

                return $field;
            })->all();

        return $data;
    }
}
