<?php
namespace Database\Seeders;
use App\Models\Competition;
use Illuminate\Database\Seeder;

/** Jadwal dan target CONTOH; sesuaikan dengan pedoman resmi. */
class KompetisiSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['PKM' => ['tim', 90], 'P2MW' => ['tim', 45], 'PPK Ormawa' => ['tim', 30], 'Pilmapres' => ['individu', 60], 'Gemastik' => ['tim', 75]] as $name => [$mode, $days]) {
            Competition::firstOrCreate(['name' => $name, 'year' => 2027], ['mode' => $mode, 'description' => "Seleksi internal {$name} (jadwal contoh).", 'open_at' => today(), 'close_at' => today()->addDays($days), 'target' => 20]);
        }
    }
}
