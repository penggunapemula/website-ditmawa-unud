<?php

namespace App\Operator\Resources;

use App\Models\Faq;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class FaqResource extends Resource
{
    public string $key = 'faq';

    public string $label = 'Tanya Jawab';

    public string $model = Faq::class;

    public array $search = ['question', 'answer'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['question' => ['Pertanyaan'], 'category' => ['Kategori'], 'sort_order' => ['Urutan'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('question', 'Pertanyaan')->type('text')->required()->wide(),
            F::make('category', 'Kategori')->type('text')->required()->rule('max:50'),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
            F::make('answer', 'Jawaban')->type('textarea')->required(),
        ];
    }
}
