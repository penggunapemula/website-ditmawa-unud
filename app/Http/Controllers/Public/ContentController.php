<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\Competition;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Organization;
use App\Models\OrganizationalPosition;
use App\Models\Scholarship;
use App\Models\Service;
use App\Models\Story;
use App\Modules\Prestasi\Models\Achievement;
use App\Support\Calendar;
use App\Support\Stats;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function home()
    {
        $featured = News::published()->with('category')->orderByDesc('is_featured')->latest('published_at')->first();

        return view('public.home', [
            'banners' => Banner::where('is_active', true)
                ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))->orderBy('sort_order')->get(),
            'featured' => $featured,
            'news' => News::published()->with('category')->when($featured, fn ($q) => $q->whereKeyNot($featured->id))->latest('published_at')->take(4)->get(),
            'announcements' => Announcement::live()->take(4)->get(),
            'agendas' => Agenda::published()->where('start_at', '>=', today())->orderBy('start_at')->take(4)->get(),
            'open' => Competition::where('open_at', '<=', today())->where('close_at', '>=', today())->orderBy('close_at')->take(3)->get(),
            'openScholarships' => Scholarship::published()->where('open_at', '<=', today())->where('close_at', '>=', today())->orderBy('close_at')->take(3)->get(),
            'stats' => collect(Stats::build())->only(['prestasi', 'beasiswa', 'pkm', 'ormawa']),
            'achievements' => Achievement::published()->with('level')->latest('event_date')->take(4)->get(),
            'galleries' => Gallery::where('is_published', true)->with('images')->latest('event_date')->take(8)->get(),
            'links' => ExternalLink::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'documents' => DirectorateDocument::where('is_public', true)->latest('published_at')->latest('id')->take(4)->get(),
            'organizations' => Organization::where('is_active', true)->orderBy('name')->take(3)->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profile', ['documents' => DirectorateDocument::where('is_public', true)->whereRaw('lower(category) = ?', ['profil'])->latest('published_at')->get()]);
    }

    public function organization()
    {
        return view('public.organization', ['positions' => OrganizationalPosition::where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function news(Request $request)
    {
        $query = News::published()->with(['category', 'author'])->latest('published_at')
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('title', 'like', "%{$t}%")->orWhere('excerpt', 'like', "%{$t}%")))
            ->when($request->query('kategori'), fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)));

        return view('public.news.index', ['news' => $query->paginate(9)->withQueryString(), 'categories' => NewsCategory::where('is_active', true)->orderBy('name')->get()]);
    }

    public function newsShow(News $news)
    {
        abort_unless(News::published()->whereKey($news->id)->exists(), 404);

        return view('public.news.show', [
            'news' => $news->load(['category', 'author']),
            'related' => News::published()->whereKeyNot($news->id)->orderByRaw('category_id = ? desc', [$news->category_id])->latest('published_at')->take(3)->get(),
        ]);
    }

    public function announcements()
    {
        return view('public.announcements.index', ['announcements' => Announcement::live()->reorder()->orderByRaw("priority = 'penting' desc")->latest('published_at')->paginate(12)]);
    }

    public function announcementShow(Announcement $announcement)
    {
        abort_unless(Announcement::live()->whereKey($announcement->id)->exists(), 404);

        return view('public.announcements.show', ['item' => $announcement]);
    }

    public function agenda(Request $request)
    {
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('bulan')) ? Carbon::createFromFormat('!Y-m', $request->query('bulan')) : today()->startOfMonth();
        $state = $request->query('status');
        $all = Agenda::published()->orderBy('start_at')->get();
        $stateOf = fn (Agenda $a) => $a->start_at->isFuture() ? 'mendatang' : (($a->end_at ?? $a->start_at->copy()->endOfDay())->isPast() ? 'selesai' : 'berlangsung');

        return view('public.agenda', [
            'month' => $month,
            'months' => $all->toBase()->map(fn ($a) => $a->start_at->format('Y-m'))->push($month->format('Y-m'))->unique()->sort()->values(),
            'state' => $state,
            'all' => $all,
            'list' => $all->filter(fn ($a) => $request->query('bulan') ? $a->start_at->isSameMonth($month) : ($state ? true : $stateOf($a) !== 'selesai'))
                ->filter(fn ($a) => ! $state || $stateOf($a) === $state)->values(),
            'stateOf' => $stateOf,
        ]);
    }

    public function agendaIcs(Agenda $agenda)
    {
        abort_unless($agenda->status === 'published', 404);

        return $this->ics(Calendar::events()->where('uid', "agenda-{$agenda->id}"), "agenda-{$agenda->id}");
    }

    public function calendar()
    {
        return view('public.calendar', ['events' => Calendar::events()->filter(fn ($e) => $e['end']->gte(today()))->values()]);
    }

    public function calendarIcs(Request $request)
    {
        $ids = array_filter(explode(',', (string) $request->query('uid')));

        return $this->ics(Calendar::events()->when($request->query('jenis'), fn ($c, $t) => $c->where('type', $t))->when($ids, fn ($c) => $c->whereIn('uid', $ids)), 'kalender-ditmawa');
    }

    private function ics($events, string $name)
    {
        return response(Calendar::ics($events), 200, ['Content-Type' => 'text/calendar; charset=utf-8', 'Content-Disposition' => "attachment; filename=\"{$name}.ics\""]);
    }

    public function gallery(Request $request)
    {
        return view('public.gallery', [
            'galleries' => Gallery::where('is_published', true)->with('images')->when($request->query('tahun'), fn ($q, $y) => $q->whereYear('event_date', (int) $y))->latest('event_date')->paginate(12)->withQueryString(),
            'years' => Gallery::where('is_published', true)->whereNotNull('event_date')->pluck('event_date')->map->year->unique()->sortDesc(),
        ]);
    }

    public function documents(Request $request)
    {
        return view('public.documents', [
            'documents' => DirectorateDocument::where('is_public', true)
                ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('title', 'like', "%{$t}%")->orWhere('description', 'like', "%{$t}%")))
                ->when($request->query('kategori'), fn ($q, $c) => $q->where('category', $c))
                ->latest('published_at')->paginate(15)->withQueryString(),
            'categories' => DirectorateDocument::where('is_public', true)->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function documentDownload(Request $request, DirectorateDocument $document)
    {
        abort_unless($document->is_public && Storage::disk('public')->exists($document->file_path), 404);
        if ($request->boolean('lihat') && $document->mime_type === 'application/pdf') {
            return Storage::disk('public')->response($document->file_path, $document->original_filename);
        }
        $document->increment('download_count');

        return Storage::disk('public')->download($document->file_path, $document->original_filename);
    }

    public function faq()
    {
        return view('public.faq', ['faqs' => Faq::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category')]);
    }

    public function search(Request $request)
    {
        $term = $this->term($request);

        return view('public.search', ['term' => $term, 'groups' => $this->findContent($term, 10)]);
    }

    /** Saran langsung di bawah kotak cari; sumber datanya sama dengan halaman pencarian. */
    public function suggest(Request $request)
    {
        $items = collect($this->findContent($this->term($request), 3))
            ->flatMap(fn ($rows, $group) => $rows->map(fn ($row) => ['title' => $row['title'], 'group' => $group, 'url' => $row['url']]))
            ->take(8)->values();

        return response()->json(['items' => $items]);
    }

    private function term(Request $request): string
    {
        $term = $request->query('q');

        return is_string($term) ? mb_substr(trim($term), 0, 80) : '';
    }

    /** @return array<string,Collection> hasil per kelompok, hanya konten yang terbit atau aktif */
    private function findContent(string $term, int $perGroup): array
    {
        if (mb_strlen($term) < 2) {
            return [];
        }
        $find = fn ($query, array $columns) => $query->where(function ($w) use ($columns, $term) {
            foreach ($columns as $c) {
                $w->orWhere($c, 'like', "%{$term}%");
            }
        })->take($perGroup)->get();
        $map = fn ($rows, $title, $url, $text) => $rows->map(fn ($r) => ['title' => $r->{$title}, 'url' => $url($r), 'text' => strip_tags((string) $r->{$text})]);

        return array_filter([
            'Berita' => $map($find(News::published(), ['title', 'excerpt']), 'title', fn ($r) => route('public.news.show', $r), 'excerpt'),
            'Pengumuman' => $map($find(Announcement::live(), ['title', 'excerpt']), 'title', fn ($r) => route('public.announcements.show', $r), 'excerpt'),
            'Layanan' => $map($find(Service::where('is_active', true), ['name', 'short_description']), 'name', fn ($r) => route('public.services').'#'.$r->slug, 'short_description'),
            'Beasiswa' => $map($find(Scholarship::published(), ['name', 'provider']), 'name', fn ($r) => route('scholarships.show', $r->slug), 'provider'),
            'Ormawa dan UKM' => $map($find(Organization::where('is_active', true), ['name', 'interest']), 'name', fn ($r) => route('organizations.show', $r->slug), 'description'),
            'Dokumen' => $map($find(DirectorateDocument::where('is_public', true), ['title', 'description']), 'title', fn ($r) => route('public.documents.download', $r), 'description'),
            'Tanya jawab' => $map($find(Faq::where('is_active', true), ['question', 'answer']), 'question', fn ($r) => route('public.faq').'#tanya-'.$r->id, 'answer'),
            'Sistem informasi' => $map($find(ExternalLink::where('is_active', true), ['name', 'description']), 'name', fn ($r) => $r->url, 'description'),
        ], fn ($rows) => $rows->isNotEmpty());
    }

    public function stories()
    {
        return view('public.stories.index', ['items' => Story::live()->latest()->paginate(9)]);
    }

    public function story(string $slug)
    {
        return view('public.stories.show', ['item' => Story::live()->with('achievement')->where('slug', $slug)->firstOrFail()]);
    }

    public function sitemap()
    {
        $urls = collect(array_keys(config('ditmawa.pages')))->map(fn ($r) => route($r))
            ->concat(News::published()->get()->map(fn ($n) => route('public.news.show', $n)))
            ->concat(Announcement::live()->get()->map(fn ($a) => route('public.announcements.show', $a)))
            ->concat(Scholarship::published()->get()->map(fn ($s) => route('scholarships.show', $s->slug)));

        return response()->view('public.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
