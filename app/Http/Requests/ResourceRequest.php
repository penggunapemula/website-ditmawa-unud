<?php

namespace App\Http\Requests;

use App\Operator\Registry;
use Illuminate\Foundation\Http\FormRequest;

class ResourceRequest extends FormRequest
{
    public function rules(): array
    {
        $resource = Registry::get((string) ($this->route('section') ?? $this->route()->defaults['resource'] ?? ''));
        $id = $this->route('id') ?? $this->route('news') ?? $this->route('announcement') ?? $this->route('competition');
        $item = $id ? $resource->model::find((int) $id) : null;
        $rules = [];
        foreach ($resource->fields($item) as $field) {
            $fieldRules = $field->rules;
            if ($field->type === 'images') {
                $rules[$field->name] = $fieldRules;
                $rules["{$field->name}.*"] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

                continue;
            }
            // Gambar yang diambil dari pustaka menggantikan kewajiban unggah.
            if ($field->type === 'image') {
                $fieldRules = array_values(array_diff($fieldRules, ['required']));
            }
            $rules[$field->name] = $fieldRules;
        }

        return $rules;
    }

    public function attributes(): array
    {
        $resource = Registry::get((string) ($this->route('section') ?? $this->route()->defaults['resource'] ?? ''));

        return collect($resource->fields(null))->mapWithKeys(fn ($f) => [$f->name => mb_strtolower($f->label)])->all();
    }
}
