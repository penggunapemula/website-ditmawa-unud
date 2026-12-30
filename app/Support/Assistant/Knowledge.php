<?php

namespace App\Support\Assistant;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Competition;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\Faq;
use App\Models\Flow;
use App\Models\Guide;
use App\Models\News;
use App\Models\Organization;
use App\Models\OrganizationalPosition;
use App\Models\Scholarship;
use App\Models\Service;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Bahan jawaban asisten: hanya konten yang juga tampil untuk publik, dibaca langsung dari database
 * pada setiap pertanyaan. Mengubah data di operator langsung mengubah jawaban.
 */
class Knowledge
{
    private const STOPWORDS = ['yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada', 'ini', 'itu', 'apa', 'apakah', 'bagaimana', 'gimana', 'cara', 'kapan', 'dimana', 'mana', 'siapa', 'berapa', 'saya', 'aku', 'kak', 'min', 'bisa', 'boleh', 'ada', 'mau', 'ingin', 'tolong', 'dong', 'ya', 'sih', 'kah', 'saja', 'unud', 'udayana', 'universitas', 'mahasiswa', 'info', 'informasi', 'tentang', 'the', 'how', 'what', 'is'];

    /** Kata yang sering dipakai pengguna => kata yang dipakai di data. */
    private const SYNONYMS = [
        'ukm' => ['ormawa', 'organisasi'], 'organisasi' => ['ormawa', 'ukm'], 'himpunan' => ['ormawa'],
        'lomba' => ['prestasi', 'kompetisi'], 'juara' => ['prestasi'], 'bantuan' => ['beasiswa'], 'ukt' => ['beasiswa', 'bantuan'], 'kipk' => ['beasiswa'],
        'alamat' => ['kontak'], 'lokasi' => ['kontak', 'alamat'], 'telepon' => ['kontak'], 'email' => ['kontak'], 'nomor' => ['kontak'], 'jam' => ['kontak', 'jadwal'], 'buka' => ['jadwal'],
        'daftar' => ['pendaftaran', 'alur'], 'deadline' => ['tenggat', 'jadwal', 'ditutup'], 'jadwal' => ['agenda', 'tenggat'], 'acara' => ['agenda'], 'kegiatan' => ['agenda'],
        'keluhan' => ['aspirasi', 'pengaduan'], 'lapor' => ['aspirasi', 'pengaduan'], 'curhat' => ['konseling'], 'stres' => ['konseling'], 'proposal' => ['pkm'], 'formulir' => ['dokumen'], 'unduh' => ['dokumen'], 'surat' => ['dokumen', 'layanan'],
    ];

    public function __construct(private Settings $settings) {}

    /**
     * Potongan paling relevan dengan pertanyaan.
     *
     * @return array<int,array{title:string,text:string,url:?string,score:int}>
     */
    public function search(string $question, int $limit = 8): array
    {
        $terms = $this->terms($question);
        if (! $terms) {
            return [];
        }

        return collect($this->chunks())
            ->map(function (array $chunk) use ($terms) {
                $title = Str::lower($chunk['title']);
                $text = Str::lower($chunk['text']);
                $score = 0;
                foreach ($terms as $term => $weight) {
                    $score += $weight * ((str_contains($title, $term) ? 4 : 0) + min(3, substr_count($text, $term)));
                }

                return $chunk + ['score' => $score];
            })
            ->filter(fn ($chunk) => $chunk['score'] > 0)
            ->sortByDesc('score')->take($limit)->values()->all();
    }

    /** Teks rujukan untuk model: yang relevan dulu, lalu kontak dan daftar halaman. */
    public function context(string $question, int $maxChars): string
    {
        $chunks = [...$this->search($question, 12), ...$this->general()];
        $out = '';
        $seen = [];
        foreach ($chunks as $chunk) {
            $block = "## {$chunk['title']}\n{$chunk['text']}".($chunk['url'] ? "\nHalaman: {$chunk['url']}" : '')."\n\n";
            if (isset($seen[$chunk['title']]) || mb_strlen($out) + mb_strlen($block) > $maxChars) {
                continue;
            }
            $seen[$chunk['title']] = true;
            $out .= $block;
        }

        return trim($out);
    }

    /** @return array<string,int> kata => bobot (kata asli 2, padanan 1) */
    private function terms(string $question): array
    {
        preg_match_all('/[\pL\pN]{2,}/u', Str::lower($question), $matches);
        $terms = [];
        foreach ($matches[0] as $word) {
            $word = preg_replace('/(nya|kah|lah)$/u', '', $word) ?: $word;
            foreach (self::SYNONYMS[$word] ?? [] as $synonym) {
                $terms[$synonym] ??= 1;
            }
            if (mb_strlen($word) >= 3 && ! in_array($word, self::STOPWORDS, true)) {
                $terms[$word] = 2;
            }
        }

        return $terms;
    }

    /** @return array<int,array{title:string,text:string,url:?string}> */
    private function general(): array
    {
        $s = $this->settings;
        $contact = array_filter([
            $s->get('address') ? 'Alamat: '.$s->get('address') : null,
            $s->get('contact_email') ? 'Email: '.$s->get('contact_email') : null,
            $s->get('contact_phone') ? 'Telepon: '.$s->get('contact_phone') : null,
            $s->get('service_hours') ? 'Jam layanan: '.$s->get('service_hours') : null,
            $s->get('open_time') && $s->get('close_time') ? "Buka hari kerja {$s->get('open_time')} sampai {$s->get('close_time')} WITA" : null,
        ]);

        return [
            $this->chunk('Kontak dan jam layanan Direktorat Kemahasiswaan', $contact ? implode("\n", $contact) : 'Kontak belum diisi operator.', route('public.contact')),
            $this->chunk('Halaman utama website', implode("\n", [
                'Katalog layanan: '.route('public.services'), 'Beasiswa: '.route('scholarships.index'), 'PKM: '.route('pkm.public.index'),
                'Ormawa dan UKM: '.route('organizations.index'), 'Alur pendaftaran: '.route('public.flow'), 'Konseling: '.route('public.counseling'),
                'Agenda: '.route('public.agenda'), 'Dokumen: '.route('public.documents'), 'Tanya jawab: '.route('public.faq'),
                'Aspirasi dan pengaduan: '.route('aspirations.create'),
            ]), null),
        ];
    }

    /** @return array<int,array{title:string,text:string,url:?string}> */
    public function chunks(): array
    {
        $s = $this->settings;
        $chunks = $this->general();
        $sample = app()->isProduction() ? null : DB::table('sample_records')->get()->groupBy('model')->map(fn ($r) => $r->pluck('record_id')->flip());
        $hidden = app()->isProduction() ? DB::table('sample_records')->get()->groupBy('model')->map(fn ($r) => $r->pluck('record_id')->all()) : collect();

        // Data contoh tidak pernah dipakai di produksi; di lokal dipakai dengan label yang jelas.
        $add = function ($query, callable $map) use (&$chunks, $sample, $hidden) {
            $class = get_class($query->getModel());
            foreach ($query->when($hidden->get($class), fn ($q, $ids) => $q->whereKeyNot($ids))->limit(60)->get() as $row) {
                [$title, $text, $url] = $map($row);
                if ($sample?->get($class)?->has($row->getKey())) {
                    $text = "[DATA CONTOH, bukan informasi resmi]\n".$text;
                }
                $chunks[] = $this->chunk($title, $text, $url);
            }
        };

        // Catatan operator dan berkas bawaan: satu paragraf = satu potongan, baris pertama = judul.
        $notes = trim($s->get('ai_knowledge')."\n\n".(is_file($file = resource_path('ai/pengetahuan.md')) ? file_get_contents($file) : ''));
        foreach (preg_split('/\R\s*\R/', $notes) as $paragraph) {
            if (($paragraph = trim($paragraph)) !== '') {
                $chunks[] = $this->chunk(mb_substr(ltrim(strtok($paragraph, "\r\n"), '# '), 0, 90), $paragraph, null);
            }
        }

        $profile = implode("\n", array_filter([$s->get('profile_description'), $s->get('motto') ? 'Motto: '.$s->get('motto') : null, $s->get('vision') ? 'Visi: '.$s->get('vision') : null, $s->get('mission') ? 'Misi: '.$s->get('mission') : null, $s->get('duties') ? 'Tugas: '.$s->get('duties') : null]));
        if ($profile !== '') {
            $chunks[] = $this->chunk('Profil Direktorat Kemahasiswaan', $profile, route('directorate.profile'));
        }
        $counseling = implode("\n", array_filter([$s->get('counseling_name'), $s->get('counseling_contact'), $s->get('counseling_hours'), $s->get('counseling_url'), $s->get('emergency_contact') ? 'Darurat: '.$s->get('emergency_contact') : null, $s->get('taskforce_contact') ? 'Satgas kekerasan: '.$s->get('taskforce_contact') : null]));
        if ($counseling !== '') {
            $chunks[] = $this->chunk('Konseling dan kontak darurat', $counseling, route('public.counseling'));
        }

        $add(Faq::where('is_active', true)->orderBy('sort_order'), fn ($r) => [$r->question, $r->answer, route('public.faq')]);
        $add(Service::where('is_active', true)->orderBy('sort_order'), fn ($r) => ["Layanan: {$r->name}", $this->lines([$r->short_description, $r->content, 'Peserta' => $r->participants, 'Syarat' => $r->requirements, 'Prosedur' => $r->procedure, 'Kontak' => $r->contact]), route('public.services')]);
        $add(Scholarship::published()->latest('close_at'), fn ($r) => ["Beasiswa: {$r->name}", $this->lines([$r->description, 'Penyedia' => $r->provider, 'Cakupan' => $r->coverage, 'Syarat' => $r->requirements, 'Berkas' => $r->documents, 'Pendaftaran' => $this->period($r->open_at, $r->close_at), 'Situs' => $r->official_url]), route('scholarships.show', $r->slug)]);
        $add(Competition::where('close_at', '>=', today()->subDays(30))->orderBy('close_at'), fn ($r) => ["Jadwal pendaftaran: {$r->name}", $this->lines([$r->description, 'Program' => $r->program, 'Pendaftaran' => $this->period($r->open_at, $r->close_at), 'Daftar di' => $r->registration_url]), route('public.calendar')]);
        $add(Flow::where('is_published', true)->orderBy('sort_order'), fn ($r) => ["Alur pendaftaran: {$r->title}", $this->lines(['Program' => $r->program, 'Langkah' => collect($r->steps)->values()->map(fn ($step, $i) => ($i + 1).'. '.(is_array($step) ? trim(($step['title'] ?? '').': '.($step['description'] ?? $step['text'] ?? ''), ': ') : $step))->implode("\n"), 'Daftar di' => $r->register_url]), route('public.flow')]);
        $add(Organization::where('is_active', true)->orderBy('name'), fn ($r) => ["{$r->type}: {$r->name}", $this->lines([$r->description, 'Minat' => $r->interest, 'Kegiatan' => $r->activities, 'Kontak' => $r->contact, 'Rekrutmen' => $r->is_recruiting ? 'sedang dibuka' : null]), route('organizations.index')]);
        $add(OrganizationalPosition::where('is_active', true)->orderBy('sort_order'), fn ($r) => ["Pejabat: {$r->title} {$r->unit_name}", $this->lines(['Nama' => $r->name, 'Email' => $r->email, $r->description]), route('directorate.organization')]);
        $add(Agenda::published()->where('start_at', '>=', today())->orderBy('start_at'), fn ($r) => ["Agenda: {$r->title}", $this->lines(['Waktu' => $r->start_at->translatedFormat('j F Y H:i').' WITA', 'Tempat' => $r->location, $r->description]), route('public.agenda')]);
        $add(Announcement::live(), fn ($r) => ["Pengumuman: {$r->title}", $this->lines([$r->excerpt, $r->body]), route('public.announcements.show', $r)]);
        $add(News::published()->latest('published_at'), fn ($r) => ["Berita: {$r->title}", $this->lines([$r->excerpt, 'Terbit' => $r->published_at?->translatedFormat('j F Y')]), route('public.news.show', $r)]);
        $add(DirectorateDocument::where('is_public', true)->latest('published_at'), fn ($r) => ["Dokumen: {$r->title}", $this->lines(['Kategori' => $r->category, $r->description, 'Tersedia untuk diunduh di halaman Dokumen.']), route('public.documents')]);
        $add(Guide::where('is_active', true)->orderBy('sort_order'), fn ($r) => ["Panduan mahasiswa baru: {$r->title}", $this->lines([$r->description, 'Tautan' => $r->url]), route('public.guide')]);
        $add(ExternalLink::where('is_active', true)->orderBy('sort_order'), fn ($r) => ["Sistem informasi: {$r->name}", $this->lines([$r->description, 'Alamat' => $r->url]), route('public.systems')]);

        return $chunks;
    }

    private function chunk(string $title, ?string $text, ?string $url): array
    {
        return ['title' => trim($title), 'text' => Str::limit(trim(html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '</li>'], "\n", (string) $text)))), 900), 'url' => $url];
    }

    private function lines(array $parts): string
    {
        return collect($parts)->filter()->map(fn ($value, $label) => is_string($label) ? "{$label}: {$value}" : $value)->implode("\n");
    }

    private function period($open, $close): ?string
    {
        return $open && $close ? $open->translatedFormat('j F Y').' sampai '.$close->translatedFormat('j F Y') : null;
    }
}
