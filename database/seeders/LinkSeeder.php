<?php

namespace Database\Seeders;

use App\Models\ExternalLink;
use Illuminate\Database\Seeder;

class LinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            'Kemahasiswaan' => [['SINMAWA Unud', 'https://sinmawa.unud.ac.id', 'Sistem informasi kemahasiswaan.'], ['Daftar Organisasi Mahasiswa', 'https://sinmawa.unud.ac.id/beranda/kemahasiswaan', 'Daftar organisasi mahasiswa di SINMAWA.'], ['Dana Perbantuan', 'https://sinmawa.unud.ac.id/beranda/dana-perbantuan', 'Informasi dana perbantuan kegiatan mahasiswa.'], ['Biro Kemahasiswaan Unud', 'https://www.unud.ac.id/in/unit4-Biro-Kemahasiswaan-.html', 'Halaman unit di laman universitas.'], ['SIM PKM Unud', 'https://pkm.unud.ac.id', 'Pengelolaan PKM di lingkungan Unud.'], ['siSAKTI (SKP Mahasiswa)', 'https://sisakti.unud.ac.id', 'Pencatatan satuan kredit partisipasi mahasiswa.']],
            'Beasiswa dan keuangan' => [['Beasiswa Unud', 'https://beasiswa.unud.ac.id', 'Informasi dan pendaftaran beasiswa.'], ['UKT-Ku', 'https://ukt-ku.unud.ac.id', 'Layanan uang kuliah tunggal.']],
            'Akademik dan akun' => [['SIMAK-NG', 'https://simak-ng.unud.ac.id', 'Sistem informasi akademik.'], ['IMISSU', 'https://imissu.unud.ac.id', 'Akun tunggal layanan Unud.'], ['Kampus Berdampak / MBKM', 'https://mbkm.unud.ac.id', 'Program belajar di luar kampus.']],
            'Karier dan alumni' => [['Career Development Center', 'https://cdc.unud.ac.id', 'Layanan karier mahasiswa dan lulusan.'], ['Alumni Unud', 'https://alumni.unud.ac.id', 'Jejaring alumni.']],
            'Universitas' => [['Universitas Udayana', 'https://www.unud.ac.id', 'Laman resmi universitas.'], ['PPID Unud', 'https://ppid.unud.ac.id', 'Layanan informasi publik.']],
            'Nasional' => [['SIMKATMAWA', 'https://simkatmawa.kemdiktisaintek.go.id', 'Pemeringkatan kemahasiswaan.'], ['SIMBelmawa PKM', 'https://simbelmawa.kemdiktisaintek.go.id/pkm/', 'Pengusulan dan pelaporan PKM.'], ['KIP Kuliah', 'https://kip-kuliah.kemdiktisaintek.go.id', 'Bantuan biaya pendidikan.'], ['PDDikti', 'https://pddikti.kemdiktisaintek.go.id', 'Pangkalan data pendidikan tinggi.']],
        ];
        $order = 0;
        foreach ($links as $category => $rows) {
            foreach ($rows as [$name, $url, $description]) {
                ExternalLink::withTrashed()->updateOrCreate(['url' => $url], ['name' => $name, 'category' => $category, 'description' => $description, 'sort_order' => ++$order, 'is_active' => true, 'target' => '_blank']);
            }
        }
    }
}
