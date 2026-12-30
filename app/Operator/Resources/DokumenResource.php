<?php

namespace App\Operator\Resources;

use App\Models\DirectorateDocument;
use App\Operator\Field as F;
use App\Operator\Resource;
use App\Support\DocumentFile;
use App\Support\MediaStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DokumenResource extends Resource
{
    public string $key = 'dokumen';

    public string $label = 'Dokumen';

    public string $model = DirectorateDocument::class;

    public ?array $publish = ['is_public', true, false];

    public function columns(): array
    {
        return ['title' => ['Judul'], 'category' => ['Kategori'], 'file_size' => ['Ukuran', 'size'], 'download_count' => ['Unduhan'], 'is_public' => ['Publik', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        $file = F::make('file', $item ? 'Ganti berkas' : 'Berkas')->type('file');

        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('category', 'Kategori')->type('text')->required()->rule('max:50'),
            F::make('is_public', 'Tampilkan ke publik')->type('checkbox'),
            F::make('description', 'Deskripsi')->type('textarea'),
            $item ? $file : $file->required(),
        ];
    }

    public function previewUrl(Model $item): ?string
    {
        return route('operator.documents.file', $item);
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        if ($file = $request->file('file')) {
            $data['file_path'] = MediaStore::put($file, 'documents');
            $data['original_filename'] = $file->getClientOriginalName();
            $data['mime_type'] = DocumentFile::MIMES[strtolower($file->getClientOriginalExtension())] ?? $file->getMimeType();
            $data['file_size'] = $file->getSize();
        }
        unset($data['file']);
        if (! $item) {
            $data['published_at'] = now();
            $data['created_by'] = $request->user()->id;
        }

        return $data;
    }
}
