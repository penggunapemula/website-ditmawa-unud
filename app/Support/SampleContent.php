<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\Competition;
use App\Models\Flow;
use App\Models\Gallery;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Organization;
use App\Models\OrganizationalPosition;
use App\Models\SampleStat;
use App\Models\Scholarship;
use App\Models\Story;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Database\Seeders\FlowSeeder;
use Database\Seeders\SampleDataSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Isi contoh untuk peragaan. Setiap judul memuat "(contoh)". Catatan yang judulnya
 * sudah diubah operator (tanda "(contoh)" dihilangkan) dianggap data asli dan dibiarkan.
 */
class SampleContent
{
    private const MARK = '(contoh)';

    public static function installed(): bool
    {
        return DB::table('sample_records')->exists();
    }

    public static function install(): int
    {
        if (self::installed()) {
            return 0;
        }
        $operator = User::orderBy('id')->first()
            ?? throw new RuntimeException('Belum ada akun operator. Jalankan "php artisan operator:buat" terlebih dahulu.');

        foreach (File::files(database_path('seeders/contoh')) as $file) {
            Storage::disk('public')->put('contoh/'.$file->getFilename(), $file->getContents());
        }
        (new FlowSeeder)->run();
        (new SampleDataSeeder)->run();

        return DB::transaction(function () use ($operator) {
            self::news($operator);
            self::announcements();
            self::agendas();
            self::services();
            self::organizations();
            self::achievements($operator);
            self::galleries();

            return DB::table('sample_records')->count();
        });
    }

    public static function remove(): int
    {
        $removed = DB::transaction(function () {
            $count = 0;
            foreach (DB::table('sample_records')->orderByDesc('id')->get() as $row) {
                $query = method_exists($row->model, 'withTrashed') ? $row->model::withTrashed() : $row->model::query();
                $record = $query->find($row->record_id);
                if ($record && str_contains(implode(' ', [$record->title, $record->name, $record->participant_name]), self::MARK)) {
                    method_exists($record, 'forceDelete') ? $record->forceDelete() : $record->delete();
                    $count++;
                }
            }
            DB::table('sample_records')->delete();
            $count += Flow::withTrashed()->where('is_sample', true)->forceDelete();
            $count += SampleStat::query()->delete();

            return $count;
        });
        Storage::disk('public')->deleteDirectory('contoh');

        return $removed;
    }

    private static function add(string $model, array $data): Model
    {
        $record = $model::create($data);
        DB::table('sample_records')->insert(['model' => $model, 'record_id' => $record->getKey()]);

        return $record;
    }

    private static function photo(int $i): string
    {
        return 'contoh/foto-'.(($i % 8) + 1).'.webp';
    }

    private static function named(string $title): array
    {
        return [$title.' '.self::MARK, Str::slug($title).'-contoh'];
    }

    private static function news(User $operator): void
    {
        $rows = [
            ['Pembukaan pekan kreativitas mahasiswa', 'PKM', 'Mahasiswa dari berbagai fakultas memamerkan gagasan dan purwarupa mereka.'],
            ['Tim mahasiswa melaju ke babak final', 'Prestasi', 'Persiapan beberapa bulan membawa tim ke panggung penentuan.'],
            ['Pelatihan penulisan proposal', 'Kegiatan', 'Sesi pendampingan menyusun latar belakang, metode, dan anggaran.'],
            ['Temu organisasi mahasiswa', 'Kemahasiswaan', 'Pengurus himpunan dan UKM menyelaraskan agenda satu tahun.'],
            ['Bakti sosial di desa binaan', 'Kegiatan', 'Kegiatan bersama warga berfokus pada kebersihan dan literasi.'],
            ['Kelas kewirausahaan mahasiswa', 'Kemahasiswaan', 'Peserta belajar menguji ide usaha sebelum mengajukan pendanaan.'],
        ];
        foreach ($rows as $i => [$title, $category, $excerpt]) {
            [$name, $slug] = self::named($title);
            $body = "<p>{$excerpt}</p>".str_repeat('<p>Paragraf ini adalah isi contoh untuk memperlihatkan tata letak berita. Operator menggantinya dengan liputan yang sebenarnya, termasuk narasumber, waktu, tempat, dan hasil kegiatan.</p><p>Berita yang baik menjawab apa yang terjadi, siapa yang terlibat, dan apa langkah berikutnya bagi mahasiswa yang ingin ikut serta.</p>', 3);
            self::add(News::class, ['title' => $name, 'slug' => $slug, 'excerpt' => $excerpt, 'content' => $body, 'category_id' => NewsCategory::where('name', $category)->value('id'), 'author_id' => $operator->id, 'thumbnail' => self::photo($i), 'featured_image' => self::photo($i), 'image_caption' => 'Ilustrasi contoh', 'status' => 'published', 'is_featured' => $i === 0, 'published_at' => now()->subDays($i * 4 + 1)]);
        }
    }

    private static function announcements(): void
    {
        $rows = [['Jadwal verifikasi berkas beasiswa', 'penting'], ['Pendaftaran pendamping PKM', 'biasa'], ['Pemutakhiran data organisasi', 'biasa'], ['Perubahan jam layanan', 'biasa']];
        foreach ($rows as $i => [$title, $priority]) {
            [$name, $slug] = self::named($title);
            self::add(Announcement::class, ['title' => $name, 'slug' => $slug, 'excerpt' => 'Ringkasan pengumuman contoh.', 'body' => 'Ini pengumuman contoh. Operator menggantinya dengan isi, jadwal, dan lampiran yang sebenarnya.', 'category' => 'Kemahasiswaan', 'priority' => $priority, 'is_published' => true, 'published_at' => now()->subDays($i * 3 + 1)]);
        }
    }

    private static function agendas(): void
    {
        $rows = [['Sosialisasi beasiswa', 5], ['Klinik proposal PKM', 12], ['Rapat koordinasi ormawa', 19], ['Seleksi Pilmapres', 33], ['Pameran karya mahasiswa', 47], ['Pelatihan kepemimpinan', -9]];
        foreach ($rows as [$title, $days]) {
            [$name, $slug] = self::named($title);
            $start = now()->addDays($days)->setTime(9, 0);
            self::add(Agenda::class, ['title' => $name, 'slug' => $slug, 'description' => 'Agenda contoh.', 'location' => 'Kampus Bukit Jimbaran', 'start_at' => $start, 'end_at' => $start->copy()->addHours(3), 'organizer' => 'Panitia contoh', 'status' => 'published']);
        }
    }

    private static function services(): void
    {
        $rows = [['Beasiswa Prestasi Akademik', 'Prestasi', -10, 18], ['Bantuan Biaya Pendidikan', 'Bantuan biaya', -5, 41], ['Beasiswa Mitra Industri', 'Swasta', 14, 45], ['Beasiswa Daerah', 'Pemerintah daerah', -60, -12]];
        foreach ($rows as [$title, $type, $open, $close]) {
            [$name, $slug] = self::named($title);
            self::add(Scholarship::class, ['name' => $name, 'slug' => $slug, 'provider' => 'Penyedia contoh', 'type' => $type, 'description' => 'Uraian beasiswa contoh.', 'coverage' => 'Cakupan bantuan contoh', 'requirements' => "Mahasiswa aktif\nTidak sedang menerima beasiswa lain", 'documents' => "Kartu mahasiswa\nTranskrip nilai\nSurat permohonan", 'open_at' => today()->addDays($open), 'close_at' => today()->addDays($close), 'is_published' => true]);
        }
        [$name] = self::named('Program Kreativitas Mahasiswa');
        self::add(Competition::class, ['name' => $name, 'year' => now()->year, 'program' => 'PKM', 'description' => 'Jadwal contoh.', 'open_at' => today()->subDays(3), 'close_at' => today()->addDays(25)]);
        [$name, $slug] = self::named('Selamat datang di layanan kemahasiswaan');
        self::add(Banner::class, ['title' => $name, 'subtitle' => 'Banner contoh, diganti operator sesuai sorotan terbaru.', 'image' => self::photo(3), 'button_text' => 'Lihat layanan', 'button_url' => '/layanan', 'sort_order' => 1, 'is_active' => true]);
    }

    private static function organizations(): void
    {
        $rows = [['Paduan Suara', 'UKM', 'Seni dan budaya'], ['Penalaran Ilmiah', 'UKM', 'Penalaran'], ['Pencinta Alam', 'UKM', 'Sosial'], ['Bulu Tangkis', 'UKM', 'Olahraga'], ['Wirausaha Muda', 'UKM', 'Kewirausahaan'], ['Himpunan Teknik', 'Himpunan', 'Kepemimpinan']];
        foreach ($rows as $i => [$title, $type, $interest]) {
            [$name, $slug] = self::named($title);
            self::add(Organization::class, ['name' => $name, 'slug' => $slug, 'type' => $type, 'level' => $type === 'UKM' ? 'Universitas' : 'Fakultas', 'faculty' => $type === 'UKM' ? null : 'Teknik', 'interest' => $interest, 'description' => 'Profil organisasi contoh.', 'activities' => 'Latihan rutin, pelatihan anggota, dan kegiatan tahunan.', 'is_recruiting' => $i % 3 === 0, 'is_active' => true]);
        }
        $add = fn (string $title, string $unit, ?Model $parent, int $order) => self::add(OrganizationalPosition::class, ['parent_id' => $parent?->id, 'name' => "Nama Pejabat {$order} ".self::MARK, 'title' => $title, 'unit_name' => $unit, 'sort_order' => $order, 'is_active' => true]);
        $head = $add('Direktur', 'Direktorat Kemahasiswaan', null, 1);
        $a = $add('Kepala Subdirektorat', 'Penalaran dan Kreativitas', $head, 2);
        $b = $add('Kepala Subdirektorat', 'Kesejahteraan Mahasiswa', $head, 3);
        $add('Koordinator', 'PKM dan Prestasi', $a, 4);
        $add('Koordinator', 'Organisasi Mahasiswa', $a, 5);
        $add('Koordinator', 'Beasiswa', $b, 6);
    }

    private static function achievements(User $operator): void
    {
        $rows = [['Medali emas lomba karya tulis', 'Nasional', 'Penalaran', 'Teknik'], ['Juara debat bahasa', 'Wilayah', 'Akademik', 'Hukum'], ['Penampil terbaik festival tari', 'Internasional', 'Seni', 'Ilmu Budaya'], ['Juara tunggal bulu tangkis', 'Nasional', 'Olahraga', 'Kedokteran'], ['Pendanaan ide usaha', 'Nasional', 'Kewirausahaan', 'Ekonomi dan Bisnis'], ['Poster ilmiah terbaik', 'Universitas', 'Penalaran', 'Pertanian'], ['Finalis inovasi teknologi', 'Internasional', 'Akademik', 'Teknik'], ['Juara paduan suara', 'Wilayah', 'Seni', 'Pariwisata']];
        foreach ($rows as $i => [$title, $level, $category, $faculty]) {
            $record = self::add(Achievement::class, ['title' => $title.' '.self::MARK, 'participant_name' => 'Tim Mahasiswa '.($i + 1).' '.self::MARK, 'faculty' => $faculty, 'level_id' => AchievementLevel::where('name', $level)->value('id'), 'category_id' => AchievementCategory::where('name', $category)->value('id'), 'student_id' => $operator->id, 'organizer' => 'Penyelenggara contoh', 'event_date' => today()->subDays($i * 37 + 20), 'description' => 'Uraian prestasi contoh.', 'photo' => self::photo($i + 2), 'status' => 'approved', 'published_at' => now()->subDays($i + 1)]);
            if ($i === 0) {
                [$name, $slug] = self::named('Dari ruang diskusi ke panggung nasional');
                self::add(Story::class, ['title' => $name, 'slug' => $slug, 'photo' => self::photo(5), 'body' => 'Cerita contoh tentang proses tim mempersiapkan karya. Cerita asli hanya terbit dengan persetujuan orangnya.', 'achievement_id' => $record->id, 'has_consent' => true, 'is_published' => true]);
            }
        }
    }

    private static function galleries(): void
    {
        foreach (['Pekan kreativitas', 'Temu organisasi', 'Bakti sosial'] as $i => $title) {
            [$name, $slug] = self::named($title);
            $album = self::add(Gallery::class, ['title' => $name, 'slug' => $slug, 'description' => 'Album contoh.', 'cover_image' => self::photo($i * 3), 'event_date' => today()->subDays($i * 30 + 10), 'is_published' => true]);
            foreach (range(0, 3) as $j) {
                $album->images()->create(['image_path' => self::photo($i * 3 + $j), 'caption' => "{$title} ".self::MARK.' '.($j + 1), 'sort_order' => $j]);
            }
        }
    }
}
