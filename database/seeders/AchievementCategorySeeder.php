<?php

namespace Database\Seeders;

use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Database\Seeder;

class AchievementCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Akademik', 'Non-Akademik (Seni & Olahraga)', 'Karya Ilmiah & Inovasi', 'Kewirausahaan', 'Organisasi & Sosial'] as $name) {
            AchievementCategory::firstOrCreate(['name' => $name], ['is_active' => true]);
        }
        foreach (['Kampus' => 1, 'Daerah/Provinsi' => 2, 'Nasional' => 3, 'Regional/ASEAN' => 4, 'Internasional' => 5] as $name => $order) {
            AchievementLevel::firstOrCreate(['name' => $name], ['sort_order' => $order]);
        }
    }
}
