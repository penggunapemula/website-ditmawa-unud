<?php

namespace Database\Seeders;

use App\Models\SampleStat;
use Illuminate\Database\Seeder;

/** Data contoh untuk grafik statistik; hanya dipakai selama database belum berisi data nyata. */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        if (SampleStat::exists()) {
            return;
        }
        $faculties = ['Teknik', 'Kedokteran', 'Hukum', 'Ekonomi dan Bisnis'];
        $groups = ['prestasi' => ['Universitas', 'Wilayah', 'Nasional', 'Internasional'], 'beasiswa' => ['KIP Kuliah', 'Prestasi'], 'pkm' => ['PKM-K', 'PKM-RE'], 'p2mw' => ['Bisnis Digital'], 'pilmapres' => ['Sarjana'], 'ormawa' => ['UKM', 'Himpunan']];
        foreach (array_keys($groups) as $m => $metric) {
            foreach ([now()->year - 2, now()->year - 1, now()->year] as $y => $year) {
                foreach ($faculties as $f => $faculty) {
                    SampleStat::create(['metric' => $metric, 'year' => $year, 'faculty' => $faculty, 'label' => $groups[$metric][($f + $y) % count($groups[$metric])], 'value' => 3 + (($m + 2) * ($f + 3) * ($y + 2)) % 17]);
                }
            }
        }
    }
}
