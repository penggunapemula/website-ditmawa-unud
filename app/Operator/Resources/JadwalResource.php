<?php

namespace App\Operator\Resources;

use App\Models\Competition;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class JadwalResource extends Resource
{
    public string $key = 'jadwal';

    public string $label = 'Jadwal Pendaftaran';

    public string $model = Competition::class;

    public array $search = ['name'];

    public function columns(): array
    {
        return ['name' => ['Program'], 'year' => ['Periode'], 'open_at' => ['Buka', 'date'], 'close_at' => ['Tutup', 'date'], 'open_state' => ['Status', 'state']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama')->type('text')->required()->wide(),
            F::make('program', 'Program')->options(['PKM', 'PPKO', 'P2MW', 'Pilmapres', 'Lainnya'])->required(),
            F::make('year', 'Periode (tahun)')->type('number')->required()->rule('between:2020,2100'),
            F::make('mode', 'Peserta')->options(['tim' => 'Tim', 'individu' => 'Perorangan'])->required(),
            F::make('open_at', 'Buka')->type('date')->required(),
            F::make('close_at', 'Tutup')->type('date')->required()->rule('after_or_equal:open_at'),
            F::make('registration_url', 'Tautan pendaftaran')->type('url'),
            F::make('description', 'Keterangan')->type('textarea')->rule('max:1000'),
        ];
    }
}
