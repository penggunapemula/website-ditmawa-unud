<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\News;
use App\Models\OrganizationalPosition;
use App\Models\Service;
use App\Services\DirectorateWebsiteService;
use Illuminate\Http\Request;

class DirectoratePublicController extends Controller
{
    public function __construct(private readonly DirectorateWebsiteService $website)
    {
    }

    public function home()
    {
        $featuredNews = News::published()->with('category')->where('is_featured', true)->latest('published_at')->first();
        $news = News::published()->with('category')->when($featuredNews, fn ($q) => $q->whereKeyNot($featuredNews->id))->latest('published_at')->take(6)->get();

        return view('public.home', [
            'settings' => $this->website->settings(),
            'banners' => \App\Models\Banner::query()->where('is_active', true)->latest('sort_order')->get(),
            'featuredNews' => $featuredNews,
            'news' => $news,
            'announcements' => Announcement::live()->take(5)->get(),
            'agendas' => Agenda::published()->where('start_at', '>=', now()->startOfDay())->orderBy('start_at')->take(4)->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->take(8)->get(),
            'links' => ExternalLink::query()->where('is_active', true)->orderBy('sort_order')->take(8)->get(),
            'galleries' => Gallery::query()->where('is_published', true)->latest('event_date')->take(6)->with('images')->get(),
        ]);
    }

<<<<<<< HEAD
    public function profile()
    {
        return view('public.profile', ['settings' => $this->website->settings()]);
    }

=======
>>>>>>> main
    public function vision()
    {
        return view('public.vision', ['settings' => $this->website->settings()]);
    }

<<<<<<< HEAD
    public function organization()
    {
        $positions = OrganizationalPosition::query()->where('is_active', true)->orderBy('sort_order')->get();
        $roots = $positions->whereNull('parent_id');

        return view('public.organization', ['settings' => $this->website->settings(), 'roots' => $roots, 'positions' => $positions]);
=======
    public function about()
    {
        $positions = OrganizationalPosition::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('public.about', ['settings' => $this->website->settings(), 'positions' => $positions]);
>>>>>>> main
    }

    public function news(Request $request)
    {
        $query = News::published()->with(['category', 'author'])->latest('published_at');
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->q.'%')->orWhere('excerpt', 'like', '%'.$request->q.'%'));
        }
        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        return view('public.news.index', [
            'news' => $query->paginate(9)->withQueryString(),
            'categories' => \App\Models\NewsCategory::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function newsShow(News $news)
    {
        abort_unless($news->status === 'published', 404);

        return view('public.news.show', [
            'news' => $news->load(['category', 'author']),
            'related' => News::published()->whereKeyNot($news->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function announcements()
    {
        return view('public.announcements', ['announcements' => Announcement::live()->paginate(12)]);
    }

    public function announcementShow(Announcement $announcement)
    {
        abort_unless($announcement->is_published, 404);
        if ($announcement->expires_at && $announcement->expires_at->isPast()) {
            abort(404);
        }

        return view('public.announcement-show', ['announcement' => $announcement]);
    }

    public function agenda()
    {
        return view('public.agenda', ['agendas' => Agenda::published()->orderByDesc('start_at')->paginate(12)]);
    }

    public function services()
    {
<<<<<<< HEAD
        return view('public.services', ['services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get()]);
=======
        return view('public.services', ['services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get(), 'programs' => config('programs')]);
    }

    public function programExport(Request $request, string $format)
    {
        $category = strtoupper((string) $request->query('kategori'));
        $term = mb_strtolower(trim((string) $request->query('q')));
        $rows = collect(config('programs'))
            ->when($category !== '', fn ($c) => $c->only($category))
            ->flatMap(fn ($group, $key) => collect($group['items'])->map(fn ($item) => ['category' => $key] + $item))
            ->filter(fn ($r) => $term === '' || str_contains(mb_strtolower(implode(' ', $r)), $term))
            ->values()->all();
        $name = 'daftar-program-'.strtolower($category ?: 'semua');

        if ($format === 'pdf') {
            return response(\App\Support\SimplePdf::table('Daftar Program '.($category ?: 'Kemahasiswaan'), $rows), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => "attachment; filename=\"$name.pdf\""]);
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kategori', 'Kode', 'Nama', 'Deskripsi', 'Peserta']);
            foreach ($rows as $r) {
                fputcsv($out, array_values($r));
            }
            fclose($out);
        }, "$name.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
>>>>>>> main
    }

    public function systems()
    {
        return view('public.systems', ['links' => ExternalLink::query()->where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function gallery()
    {
        return view('public.gallery', ['galleries' => Gallery::query()->where('is_published', true)->with('images')->latest('event_date')->paginate(12)]);
    }

    public function documents(Request $request)
    {
        $query = DirectorateDocument::query()->where('is_public', true)->latest('published_at');
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->q.'%')->orWhere('description', 'like', '%'.$request->q.'%'));
        }

        return view('public.documents', ['documents' => $query->paginate(12)->withQueryString()]);
    }

    public function documentDownload(DirectorateDocument $document)
    {
        abort_unless($document->is_public, 404);
        $document->increment('download_count');

        return \Illuminate\Support\Facades\Storage::disk('public')->download($document->file_path, $document->original_filename);
    }

    public function faq()
    {
        return view('public.faq', ['faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function contact()
    {
        return view('public.contact', ['settings' => $this->website->settings()]);
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q'));
        $news = $term === '' ? collect() : News::published()->where('title', 'like', '%'.$term.'%')->latest('published_at')->take(10)->get();
        $announcements = $term === '' ? collect() : Announcement::live()->where('title', 'like', '%'.$term.'%')->take(10)->get();
        $services = $term === '' ? collect() : Service::query()->where('is_active', true)->where('name', 'like', '%'.$term.'%')->take(10)->get();

        return view('public.search', compact('term', 'news', 'announcements', 'services'));
    }
}
