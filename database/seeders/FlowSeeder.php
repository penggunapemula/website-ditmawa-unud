<?php

namespace Database\Seeders;

use App\Models\Flow;
use Illuminate\Database\Seeder;

/** Alur gambaran umum, berlabel data contoh sampai operator mencocokkannya dengan pedoman resmi. */
class FlowSeeder extends Seeder
{
    public function run(): void
    {
        $step = fn (string $title, string $shape, string $phase, string $lane, string $text, string $docs = '', string $no = '') => compact('title', 'shape', 'phase', 'lane', 'text', 'docs', 'no') + ['due' => '', 'url' => ''];
        $subjects = ['Prestasi' => 'bukti prestasi', 'Beasiswa' => 'berkas beasiswa', 'PKM' => 'proposal PKM', 'PPKO' => 'proposal PPKO', 'P2MW' => 'rencana usaha', 'Pilmapres' => 'portofolio dan gagasan kreatif'];
        $order = 0;
        foreach ($subjects as $program => $item) {
            Flow::withTrashed()->firstOrCreate(['program' => $program], [
                'title' => "Perjalanan pendaftaran {$program}",
                'sort_order' => ++$order,
                'is_sample' => true,
                'is_published' => true,
                'steps' => [
                    $step('Baca pedoman', 'start', 'Persiapan', 'mahasiswa', 'Pelajari pedoman tahun berjalan, jadwal, dan persyaratan.', 'Pedoman program'),
                    $step("Siapkan {$item}", 'step', 'Persiapan', 'mahasiswa', "Susun {$item} beserta lampiran yang diminta.", 'Kartu mahasiswa, lampiran pendukung'),
                    $step('Kirim pendaftaran', 'step', 'Pendaftaran', 'mahasiswa', 'Kirim lewat sistem atau kanal yang diumumkan sebelum tenggat.', "Berkas {$item}"),
                    $step('Berkas lengkap?', 'ask', 'Verifikasi', 'direktorat', 'Direktorat memeriksa kelengkapan administrasi.', '', 'Perbaiki berkas lalu kirim ulang'),
                    $step('Penilaian', 'step', 'Verifikasi', 'direktorat', 'Berkas yang lengkap dinilai sesuai ketentuan program.'),
                    $step('Pengumuman hasil', 'end', 'Pengumuman', 'direktorat', 'Hasil diumumkan lewat kanal resmi Direktorat.'),
                ],
            ]);
        }
    }
}
