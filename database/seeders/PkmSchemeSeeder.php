<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use Illuminate\Database\Seeder;

class PkmSchemeSeeder extends Seeder
{
    public function run(): void
    {
        $schemes = [
            ['PKM-RE', 'PKM Riset Eksakta'], ['PKM-RSH', 'PKM Riset Sosial Humaniora'], ['PKM-K', 'PKM Kewirausahaan'],
            ['PKM-PM', 'PKM Pengabdian kepada Masyarakat'], ['PKM-PI', 'PKM Penerapan Iptek'],
            ['PKM-KC', 'PKM Karsa Cipta'], ['PKM-GFT', 'PKM Gagasan Futuristik Tertulis'], ['PKM-AI', 'PKM Artikel Ilmiah'],
            ['PKM-VGK', 'PKM Video Gagasan Konstruktif'],
        ];
        // Nama resmi skema gagasan tertulis adalah GFT: ganti kode lama GFK tanpa mengubah relasi datanya.
        if (($old = PkmScheme::where('code', 'PKM-GFK')->first()) && ! PkmScheme::where('code', 'PKM-GFT')->exists()) {
            $old->update(['code' => 'PKM-GFT', 'name' => 'PKM Gagasan Futuristik Tertulis']);
        }

        foreach ($schemes as [$code, $name]) {
            PkmScheme::firstOrCreate(['code' => $code], ['name' => $name, 'min_members' => 3, 'max_members' => 5, 'is_active' => true]);
        }

        PkmPeriod::firstOrCreate(['name' => 'PKM 2027'], [
            'academic_year_id' => AcademicYear::current()?->id, 'open_at' => now()->subWeek(), 'close_at' => now()->addMonths(3), 'is_active' => true,
        ]);
    }
}
