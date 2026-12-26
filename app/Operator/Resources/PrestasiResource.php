<?php

namespace App\Operator\Resources;

use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PrestasiResource extends Resource
{
    public string $key = 'prestasi';

    public string $label = 'Data Prestasi';

    public string $model = Achievement::class;

    public array $search = ['title', 'participant_name'];

    public array $import = ['title' => 'Nama prestasi', 'participant_name' => 'Mahasiswa atau tim', 'nim' => 'NIM', 'faculty' => 'Fakultas', 'category' => 'Kategori', 'level' => 'Tingkat', 'organizer' => 'Penyelenggara', 'event_date' => 'Tanggal', 'rank' => 'Peringkat'];

    public function columns(): array
    {
        return ['title' => ['Prestasi'], 'participant_name' => ['Mahasiswa'], 'level.name' => ['Tingkat'], 'event_date' => ['Tanggal', 'date'], 'status' => ['Status', 'status']];
    }

    public function query(): Builder
    {
        return Achievement::with(['level', 'category']);
    }

    public function filters(): array
    {
        return ['status' => ['Status', ['approved' => 'Terbit', 'draft' => 'Draf']], 'level_id' => ['Tingkat', AchievementLevel::orderBy('sort_order')->pluck('name', 'id')->all()]];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Nama prestasi')->type('text')->required()->wide(),
            F::make('participant_name', 'Mahasiswa atau tim')->type('text')->required(),
            F::make('nim', 'NIM (tidak tampil di publik)')->type('text')->rule('max:30'),
            F::make('faculty', 'Fakultas')->options(config('ditmawa.faculties'))->required(),
            F::make('category_id', 'Kategori')->options(AchievementCategory::pluck('name', 'id')->all())->required(),
            F::make('level_id', 'Tingkat')->options(AchievementLevel::orderBy('sort_order')->pluck('name', 'id')->all())->required(),
            F::make('organizer', 'Penyelenggara')->type('text')->required(),
            F::make('event_date', 'Tanggal')->type('date')->required(),
            F::make('rank', 'Peringkat atau medali')->type('text'),
            F::make('status', 'Status')->options(['draft' => 'Draf', 'approved' => 'Terbit'])->required(),
            F::make('description', 'Uraian')->type('textarea'),
            F::make('photo', 'Dokumentasi')->type('image'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        if (isset($data['status'])) {
            $data['published_at'] = $data['status'] === 'approved' ? ($item?->published_at ?? now()) : null;
        }
        // Kolom lama mewajibkan pemilik akun; operator tercatat sebagai penginput.
        $item ?? $data['student_id'] = $request->user()->id;

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->published_at ? route('prestasi.public.show', $item) : null;
    }

    public function importRow(array $data): array
    {
        $data['category_id'] = AchievementCategory::firstOrCreate(['name' => $data['category'] ?: 'Lainnya'])->id;
        $data['level_id'] = AchievementLevel::whereRaw('lower(name) = ?', [mb_strtolower($data['level'])])->value('id');
        $data['student_id'] = auth()->id();
        $data['status'] = 'draft';
        unset($data['category'], $data['level']);

        return $data;
    }
}
