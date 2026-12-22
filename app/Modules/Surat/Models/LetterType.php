<?php

namespace App\Modules\Surat\Models;

use Database\Factories\LetterTypeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterType extends Model
{
    use HasFactory;

    protected static function newFactory(): LetterTypeFactory
    {
        return LetterTypeFactory::new();
    }

    protected $fillable = [
        'code', 'name', 'description', 'requirements', 'default_destination',
        'required_documents', 'extra_fields', 'letter_template_id', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'required_documents' => 'array',
            'extra_fields' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(LetterTemplate::class, 'letter_template_id');
    }

    public function workflows(): HasMany
    {
        return $this->hasMany(LetterWorkflow::class)->orderBy('step_order');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(LetterSubmission::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    /** @return array<int,array{key:string,label:string,required:bool}> */
    public function requiredDocuments(): array
    {
        return $this->required_documents ?? [];
    }

    /** @return array<int,array{key:string,label:string,type:string,required:bool,options?:array}> */
    public function extraFields(): array
    {
        return $this->extra_fields ?? [];
    }
}
