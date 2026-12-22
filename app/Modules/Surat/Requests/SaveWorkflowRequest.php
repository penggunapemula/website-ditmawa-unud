<?php

namespace App\Modules\Surat\Requests;

use App\Modules\Surat\Enums\StepActor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveWorkflowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'steps' => ['required', 'array', 'min:1', 'max:8'],
            'steps.*' => ['required', Rule::in(array_keys(StepActor::options()))],
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            $actors = array_values($this->input('steps', []));
            if (! collect($actors)->contains(fn ($a) => StepActor::tryFrom($a)?->isSignature())) {
                $v->errors()->add('steps', 'Alur harus memuat minimal satu tahap tanda tangan.');
            }
            // Urutan wajib: tahap Prodi tidak boleh berada setelah tahap Dekanat.
            $seenDekanat = false;
            foreach ($actors as $a) {
                $actor = StepActor::tryFrom($a);
                if ($actor && ! $actor->isProdi()) {
                    $seenDekanat = true;
                } elseif ($actor && $seenDekanat) {
                    $v->errors()->add('steps', 'Tahap Program Studi harus berada sebelum tahap Dekanat.');
                    break;
                }
            }
            if (count($actors) !== count(array_unique($actors))) {
                $v->errors()->add('steps', 'Setiap jenis tahap hanya boleh muncul sekali.');
            }
        }];
    }
}
