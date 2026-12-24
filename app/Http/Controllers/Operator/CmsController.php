<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Banner;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\OrganizationalPosition;
use App\Models\Service;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function dashboard()
    {
        $counts = [
            'news' => News::count(),
            'published_news' => News::where('status', 'published')->count(),
            'draft_news' => News::where('status', 'draft')->count(),
            'announcements' => \App\Models\Announcement::count(),
            'active_announcements' => \App\Models\Announcement::live()->count(),
            'agendas' => Agenda::count(),
            'upcoming_agendas' => Agenda::published()->where('start_at', '>=', now())->count(),
            'services' => Service::count(),
            'documents' => DirectorateDocument::count(),
            'operators' => User::where('role', 'admin')->count(),
        ];

        return view('operator.dashboard', [
            'counts' => $counts,
            'latestNews' => News::latest()->take(5)->get(),
            'latestAnnouncements' => \App\Models\Announcement::latest()->take(5)->get(),
            'upcomingAgendas' => Agenda::published()->where('start_at', '>=', now())->orderBy('start_at')->take(5)->get(),
            'activities' => ActivityLog::with('user')->latest()->take(8)->get(),
        ]);
    }

    public function settings()
    {
        $settings = WebsiteSetting::query()->pluck('value', 'key')->all();

        return view('operator.settings', ['settings' => $settings]);
    }

    public function updateSettings(Request $request, ActivityLogger $logger)
    {
        $data = $request->validate([
            'site_name' => 'nullable|string|max:150',
            'site_description' => 'nullable|string|max:500',
            'profile_description' => 'nullable|string|max:10000',
            'vision' => 'nullable|string|max:5000',
            'mission' => 'nullable|string|max:10000',
            'motto' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:1000',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'social_media' => 'nullable|string|max:1000',
            'footer_description' => 'nullable|string|max:1000',
            'copyright_text' => 'nullable|string|max:255',
            'site_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        foreach (array_keys($data) as $key) {
            if ($key === 'site_logo') {
                continue;
            }
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
        }
        if ($request->hasFile('site_logo')) {
            $old = WebsiteSetting::where('key', 'site_logo')->value('value');
            $path = $request->file('site_logo')->store('branding', 'public');
            WebsiteSetting::updateOrCreate(['key' => 'site_logo'], ['value' => $path]);
            if ($old) Storage::disk('public')->delete($old);
        }

        $logger->log($request->user(), 'settings.updated', 'Memperbarui pengaturan website');

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    public function news(Request $request)
    {
        $status = (string) $request->query('status');
        $term = trim((string) $request->query('q'));
        $count = News::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('operator.news.index', [
            'news' => News::with('category')
                ->when($status === 'trash', fn ($q) => $q->onlyTrashed())
                ->when(in_array($status, ['draft', 'published', 'archived'], true), fn ($q) => $q->where('status', $status))
                ->when($term !== '', fn ($q) => $q->where('title', 'like', "%{$term}%"))
                ->latest()->paginate(12)->withQueryString(),
            'tabs' => ['' => ['Semua', $count->sum()], 'published' => ['Terbit', $count->get('published', 0)], 'draft' => ['Draf', $count->get('draft', 0)], 'archived' => ['Arsip', $count->get('archived', 0)], 'trash' => ['Sampah', News::onlyTrashed()->count()]],
            'status' => $status,
        ]);
    }

    public function newsCreate()
    {
        return view('operator.news.form', ['news' => new News(['status' => 'draft']), 'categories' => NewsCategory::where('is_active', true)->get()]);
    }

    public function newsStore(Request $request, ActivityLogger $logger)
    {
        $data = $this->newsData($request);
        $data['author_id'] = $request->user()->id;
        $news = News::create($data);
        $logger->log($request->user(), 'news.created', 'Membuat berita: '.$news->title, $news);

        return redirect()->route('operator.news.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function newsEdit(News $news)
    {
        return view('operator.news.form', ['news' => $news, 'categories' => NewsCategory::where('is_active', true)->get()]);
    }

    public function newsUpdate(Request $request, News $news, ActivityLogger $logger)
    {
        $oldThumbnail = $news->thumbnail;
        $oldFeatured = $news->featured_image;
        $data = $this->newsData($request, $news);
        $news->update($data);
        if (($data['thumbnail'] ?? null) && $oldThumbnail && ! in_array($oldThumbnail, [$news->thumbnail, $news->featured_image], true)) Storage::disk('public')->delete($oldThumbnail);
        if (($data['featured_image'] ?? null) && $oldFeatured && ! in_array($oldFeatured, [$news->thumbnail, $news->featured_image], true)) Storage::disk('public')->delete($oldFeatured);
        $logger->log($request->user(), 'news.updated', 'Memperbarui berita: '.$news->title, $news);

        return redirect()->route('operator.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function newsDestroy(News $news, ActivityLogger $logger)
    {
        $title = $news->title;
        $news->delete();
        $logger->log(request()->user(), 'news.deleted', 'Menghapus berita: '.$title);

        return back()->with('success', 'Berita dipindahkan ke Sampah. Bisa dipulihkan kapan saja.');
    }

    private function newsData(Request $request, ?News $current = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'category_id' => 'nullable|exists:news_categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
            'image_caption' => 'nullable|string|max:255',
            'video_url' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                if (! \App\Support\VideoEmbed::url($value)) $fail('Gunakan tautan video YouTube atau Vimeo yang valid.');
            }],
            'seo_title' => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);
        $base = Str::slug(($data['slug'] ?? '') ?: $data['title']) ?: 'berita';
        $data['slug'] = $base;
        for ($i = 2; News::withTrashed()->where('slug', $data['slug'])->whereKeyNot($current?->id ?? 0)->exists(); $i++) {
            $data['slug'] = "{$base}-{$i}";
        }
        $data['excerpt'] = ($data['excerpt'] ?? null) ?: Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $data['content'])))), 160);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['status'] === 'published' ? (($data['published_at'] ?? null) ?: now()) : null;
        if ($request->hasFile('thumbnail')) $data['thumbnail'] = $request->file('thumbnail')->store('news', 'public');
        else unset($data['thumbnail']);
        if ($request->hasFile('featured_image')) $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        else unset($data['featured_image']);
        // Satu gambar cukup: gambar utama dipakai juga sebagai gambar kartu.
        if (isset($data['featured_image']) && ! isset($data['thumbnail'])) $data['thumbnail'] = $data['featured_image'];

        return $data;
    }

    public function section(Request $request, string $section)
    {
        $data = match ($section) {
            'agenda' => ['items' => Agenda::latest('start_at')->paginate(12), 'title' => 'Agenda'],
            'layanan' => ['items' => Service::orderBy('sort_order')->paginate(12), 'title' => 'Layanan'],
            'tautan' => ['items' => ExternalLink::orderBy('sort_order')->paginate(12), 'title' => 'Sistem Informasi'],
            'organisasi' => ['items' => OrganizationalPosition::orderBy('sort_order')->paginate(200), 'title' => 'Struktur Organisasi'],
            'galeri' => ['items' => Gallery::latest()->paginate(12), 'title' => 'Galeri'],
            'dokumen' => ['items' => DirectorateDocument::latest()->paginate(12), 'title' => 'Dokumen'],
            'faq' => ['items' => Faq::orderBy('sort_order')->paginate(12), 'title' => 'FAQ'],
            'banner' => ['items' => Banner::orderBy('sort_order')->paginate(12), 'title' => 'Banner'],
            'menu' => ['items' => \App\Models\WebsiteMenu::orderBy('sort_order')->paginate(12), 'title' => 'Menu Website'],
            default => abort(404),
        };

        $edit = $request->filled('edit') ? $this->sectionModel($section)::find($request->integer('edit')) : null;

        return view('operator.cms.section', array_merge($data, ['section' => $section, 'edit' => $edit]));
    }

    public function sectionStore(Request $request, string $section, ActivityLogger $logger)
    {
        [$model, $data] = $this->sectionData($request, $section);
        $item = $model::create($data);
        if ($section === 'galeri' && $request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                \App\Models\GalleryImage::create([
                    'gallery_id' => $item->id,
                    'image_path' => $image->store('gallery', 'public'),
                    'sort_order' => $index,
                ]);
            }
        }
        $logger->log($request->user(), $section.'.created', 'Membuat data CMS: '.$this->itemName($item), $item);

        return back()->with('success', 'Data berhasil dibuat.');
    }

    public function sectionUpdate(Request $request, string $section, int $id, ActivityLogger $logger)
    {
        $model = $this->sectionModel($section);
        $item = $model::findOrFail($id);
        [$model, $data] = $this->sectionData($request, $section);
        $item->update($data);
        if ($section === 'galeri' && $request->hasFile('images')) {
            $offset = $item->images()->count();
            foreach ($request->file('images') as $index => $image) {
                \App\Models\GalleryImage::create([
                    'gallery_id' => $item->id,
                    'image_path' => $image->store('gallery', 'public'),
                    'sort_order' => $offset + $index,
                ]);
            }
        }
        $logger->log($request->user(), $section.'.updated', 'Memperbarui data CMS: '.$this->itemName($item), $item);

        return back()->with('success', 'Data berhasil diperbarui.');
    }

    public function sectionDestroy(string $section, int $id, ActivityLogger $logger)
    {
        $model = $this->sectionModel($section);
        $item = $model::findOrFail($id);
        foreach (['thumbnail', 'featured_image', 'poster', 'image', 'photo', 'cover_image', 'logo', 'file_path'] as $field) {
            if (isset($item->{$field}) && $item->{$field}) Storage::disk('public')->delete($item->{$field});
        }
        $name = $this->itemName($item);
        $item->delete();
        $logger->log(request()->user(), $section.'.deleted', 'Menghapus data CMS: '.$name);

        return back()->with('success', 'Data berhasil dihapus.');
    }

    private function sectionModel(string $section): string
    {
        return match ($section) {
            'agenda' => Agenda::class,
            'layanan' => Service::class,
            'tautan' => ExternalLink::class,
            'organisasi' => OrganizationalPosition::class,
            'galeri' => Gallery::class,
            'dokumen' => DirectorateDocument::class,
            'faq' => Faq::class,
            'banner' => Banner::class,
            'menu' => \App\Models\WebsiteMenu::class,
            default => abort(404),
        };
    }

    private function sectionData(Request $request, string $section): array
    {
        $model = $this->sectionModel($section);
        $data = match ($section) {
            'agenda' => $request->validate(['title'=>'required|string|max:200','description'=>'nullable|string','poster'=>'nullable|image|max:4096','location'=>'nullable|string|max:255','start_at'=>'required|date','end_at'=>'nullable|date|after_or_equal:start_at','registration_url'=>'nullable|url|max:255','organizer'=>'nullable|string|max:255','status'=>'required|in:draft,published,archived']),
            'layanan' => $request->validate(['name'=>'required|string|max:200','short_description'=>'nullable|string|max:500','content'=>'nullable|string','requirements'=>'nullable|string','procedure'=>'nullable|string','external_url'=>'nullable|url|max:255','icon'=>'nullable|string|max:50','image'=>'nullable|image|max:4096','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']),
            'tautan' => $request->validate(['name'=>'required|string|max:200','category'=>'nullable|string|max:50','description'=>'nullable|string|max:500','url'=>'required|url|max:255','target'=>'required|in:_blank,_self','logo'=>'nullable|image|max:2048','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']),
            'organisasi' => $request->validate(['name'=>'required|string|max:200','title'=>'required|string|max:200','unit_name'=>'nullable|string|max:200','parent_id'=>'nullable|exists:organizational_positions,id','description'=>'nullable|string','photo'=>'nullable|image|max:4096','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:30','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']),
            'galeri' => $request->validate(['title'=>'required|string|max:200','description'=>'nullable|string','cover_image'=>'nullable|image|max:4096','event_date'=>'nullable|date','is_published'=>'nullable|boolean','images'=>'nullable|array|max:20','images.*'=>'image|max:4096']),
            'dokumen' => $request->validate(['title'=>'required|string|max:200','category'=>'nullable|string|max:50','description'=>'nullable|string','file'=>[$request->isMethod('POST')?'required':'nullable','file','mimes:pdf,doc,docx,xls,xlsx,ppt,pptx','max:10240'],'is_public'=>'nullable|boolean']),
            'faq' => $request->validate(['question'=>'required|string|max:255','answer'=>'required|string','category'=>'nullable|string|max:50','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']),
            'banner' => $request->validate(['title'=>'required|string|max:200','subtitle'=>'nullable|string|max:1000','image'=>'nullable|image|max:4096','button_text'=>'nullable|string|max:50','button_url'=>'nullable|url|max:255','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean','starts_at'=>'nullable|date','ends_at'=>'nullable|date|after_or_equal:starts_at']),
            'menu' => $request->validate(['label'=>'required|string|max:100','parent_id'=>'nullable|exists:website_menus,id','url'=>'nullable|string|max:255','route_name'=>'nullable|string|max:100','sort_order'=>'nullable|integer|min:0','is_active'=>'nullable|boolean','is_dropdown'=>'nullable|boolean']),
            default => abort(404),
        };

        foreach (['is_active','is_published','is_public','is_dropdown'] as $field) {
            if (array_key_exists($field, $data)) $data[$field] = $request->boolean($field);
        }
        foreach (['poster','image','photo','cover_image','logo'] as $field) {
            if ($request->hasFile($field)) $data[$field] = $request->file($field)->store($section, 'public');
            else unset($data[$field]);
        }
        if ($section === 'agenda') $data['slug'] = Str::slug($data['title']);
        if (in_array($section, ['layanan','galeri'])) $data['slug'] = Str::slug($request->input('name') ?: $data['title']);
        if ($section === 'dokumen') {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $data['file_path'] = $file->store('documents', 'public');
                $data['original_filename'] = $file->getClientOriginalName();
                $data['mime_type'] = $file->getMimeType();
                $data['file_size'] = $file->getSize();
            }
            $data['is_public'] = $request->boolean('is_public');
            $data['published_at'] = now();
            $data['created_by'] = $request->user()->id;
            unset($data['file']);
        }
        if ($section === 'galeri') {
            unset($data['images']);
        }

        return [$model, $data];
    }

    private function itemName(object $item): string
    {
        return (string) ($item->title ?? $item->name ?? $item->question ?? $item->label ?? $item->slug ?? $item->id);
    }
}
