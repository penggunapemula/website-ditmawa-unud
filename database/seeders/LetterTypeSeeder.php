<?php

namespace Database\Seeders;

use App\Modules\Surat\Models\LetterTemplate;
use App\Modules\Surat\Models\LetterType;
use Illuminate\Database\Seeder;

/** Jenis surat bawaan beserta template dan alur persetujuan masing-masing (dapat diubah Admin). */
class LetterTypeSeeder extends Seeder
{
    private const IDENTITY = "Dengan ini menerangkan bahwa:\n\n> Nama | {{nama}}\n> NIM | {{nim}}\n> Program Studi | {{prodi}} ({{jenjang}})\n> Fakultas | {{fakultas}}\n> Angkatan | {{angkatan}}\n";

    public function run(): void
    {
        $ktm = ['key' => 'ktm', 'label' => 'Kartu Tanda Mahasiswa (KTM)', 'required' => true];
        $krs = ['key' => 'krs', 'label' => 'Kartu Rencana Studi (KRS) semester berjalan', 'required' => true];
        $P = 'prodi_review';
        $PS = 'prodi_sign';
        $D = 'dekanat_review';
        $DS = 'dekanat_sign';

        $types = [
            ['SKA', 'Surat Keterangan Aktif Kuliah', 'Menyatakan mahasiswa terdaftar aktif pada tahun akademik berjalan.', 'Terdaftar aktif pada semester berjalan. Unggah KRS terbaru.', null,
                [$ktm, $krs], [], [$P, $PS],
                self::IDENTITY."\nadalah benar mahasiswa aktif pada Tahun Akademik {{tahun_akademik}} di Universitas Udayana.\n\nSurat keterangan ini dibuat untuk keperluan {{keperluan}} dan ditujukan kepada {{ditujukan}}."],
            ['PKL', 'Surat Pengantar PKL / Magang', 'Pengantar resmi untuk praktik kerja lapangan atau magang di instansi/perusahaan.', 'Unggah proposal atau surat penerimaan dari instansi tujuan.', 'Pimpinan Instansi/Perusahaan',
                [$ktm, ['key' => 'proposal', 'label' => 'Proposal / surat penerimaan instansi', 'required' => true]],
                [['key' => 'instansi', 'label' => 'Nama instansi tujuan', 'type' => 'text', 'required' => true], ['key' => 'mulai', 'label' => 'Tanggal mulai', 'type' => 'date', 'required' => true], ['key' => 'selesai', 'label' => 'Tanggal selesai', 'type' => 'date', 'required' => true]],
                [$P, $PS, $D, $DS],
                self::IDENTITY."\nbermaksud melaksanakan Praktik Kerja Lapangan/Magang di {{extra.instansi}} pada tanggal {{extra.mulai}} s.d. {{extra.selesai}}.\n\nSehubungan dengan hal tersebut, kami mohon kesediaan Bapak/Ibu untuk menerima yang bersangkutan. Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih."],
            ['PNL', 'Surat Pengantar Penelitian', 'Pengantar izin pengambilan data/penelitian untuk tugas akhir.', 'Unggah proposal penelitian singkat.', 'Pimpinan Instansi/Lembaga',
                [$ktm, ['key' => 'proposal', 'label' => 'Proposal penelitian', 'required' => true]],
                [['key' => 'judul', 'label' => 'Judul penelitian', 'type' => 'text', 'required' => true], ['key' => 'lokasi', 'label' => 'Lokasi penelitian', 'type' => 'text', 'required' => true]],
                [$P, $PS, $D, $DS],
                self::IDENTITY."\nsedang menyusun tugas akhir dengan judul \"{{extra.judul}}\" dan memerlukan izin pengambilan data di {{extra.lokasi}}.\n\nDemikian surat pengantar ini dibuat agar dapat dipergunakan sebagaimana mestinya."],
            ['RBS', 'Surat Rekomendasi Beasiswa', 'Rekomendasi institusi untuk pendaftaran beasiswa.', 'Unggah transkrip nilai dan formulir/persyaratan beasiswa.', 'Penyelenggara Beasiswa',
                [$ktm, ['key' => 'transkrip', 'label' => 'Transkrip nilai terbaru', 'required' => true], ['key' => 'syarat', 'label' => 'Persyaratan beasiswa', 'required' => false]],
                [['key' => 'beasiswa', 'label' => 'Nama beasiswa', 'type' => 'text', 'required' => true]],
                [$P, $PS, $D, $DS],
                self::IDENTITY."\nadalah mahasiswa yang berkelakuan baik dan layak direkomendasikan untuk mengikuti seleksi {{extra.beasiswa}}.\n\nDemikian rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya."],
            ['SKP', 'Surat Keterangan Prestasi', 'Menyatakan prestasi mahasiswa yang tercatat di Kemahasiswaan.', 'Unggah sertifikat/bukti prestasi.', null,
                [$ktm, ['key' => 'bukti', 'label' => 'Sertifikat / bukti prestasi', 'required' => true]],
                [['key' => 'prestasi', 'label' => 'Nama prestasi', 'type' => 'text', 'required' => true]],
                [$P, $PS],
                self::IDENTITY."\ntelah meraih prestasi berupa {{extra.prestasi}}.\n\nSurat keterangan ini dibuat untuk keperluan {{keperluan}}."],
            ['PKG', 'Surat Pengantar Kegiatan / Kompetisi', 'Pengantar keikutsertaan mahasiswa pada kegiatan atau kompetisi.', 'Unggah surat undangan/panduan kegiatan.', 'Panitia Penyelenggara',
                [$ktm, ['key' => 'undangan', 'label' => 'Undangan / panduan kegiatan', 'required' => true]],
                [['key' => 'kegiatan', 'label' => 'Nama kegiatan/kompetisi', 'type' => 'text', 'required' => true], ['key' => 'tanggal', 'label' => 'Tanggal pelaksanaan', 'type' => 'date', 'required' => true]],
                [$P, $PS, $D, $DS],
                self::IDENTITY."\nakan mengikuti {{extra.kegiatan}} yang dilaksanakan pada {{extra.tanggal}}.\n\nMohon kiranya yang bersangkutan dapat diberikan kesempatan dan fasilitas yang diperlukan."],
            ['IZK', 'Surat Permohonan Izin Kegiatan', 'Permohonan izin penyelenggaraan kegiatan kemahasiswaan.', 'Unggah proposal kegiatan.', 'Dekan',
                [['key' => 'proposal', 'label' => 'Proposal kegiatan', 'required' => true]],
                [['key' => 'kegiatan', 'label' => 'Nama kegiatan', 'type' => 'text', 'required' => true], ['key' => 'lokasi', 'label' => 'Lokasi kegiatan', 'type' => 'text', 'required' => true], ['key' => 'peserta', 'label' => 'Perkiraan jumlah peserta', 'type' => 'number', 'required' => false]],
                [$P, $D, $DS],
                self::IDENTITY."\nmengajukan permohonan izin menyelenggarakan kegiatan \"{{extra.kegiatan}}\" bertempat di {{extra.lokasi}}.\n\nDemikian permohonan ini disampaikan, atas persetujuan Bapak/Ibu kami ucapkan terima kasih."],
            ['SKM', 'Surat Keterangan Mahasiswa', 'Keterangan umum status sebagai mahasiswa Universitas Udayana.', 'Tidak ada dokumen wajib.', null,
                [], [], [$P, $PS],
                self::IDENTITY."\nadalah mahasiswa Universitas Udayana. Surat keterangan ini dibuat untuk keperluan {{keperluan}}."],
        ];

        foreach ($types as $i => [$code, $name, $desc, $req, $dest, $docs, $fields, $steps, $body]) {
            $template = LetterTemplate::updateOrCreate(['name' => 'Template '.$name], ['body' => $body, 'is_active' => true]);
            $type = LetterType::updateOrCreate(['code' => $code], [
                'name' => $name, 'description' => $desc, 'requirements' => $req, 'default_destination' => $dest,
                'required_documents' => $docs, 'extra_fields' => $fields, 'letter_template_id' => $template->id,
                'is_active' => true, 'sort_order' => $i + 1,
            ]);
            if ($type->workflows()->doesntExist()) {
                foreach ($steps as $n => $actor) {
                    $type->workflows()->create(['step_order' => $n + 1, 'actor' => $actor, 'label' => \App\Modules\Surat\Enums\StepActor::from($actor)->label()]);
                }
            }
        }
    }
}
