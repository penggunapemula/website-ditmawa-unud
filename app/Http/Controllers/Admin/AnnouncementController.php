<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    private const CATEGORIES = ['layanan' => 'Layanan', 'pkm' => 'PKM', 'prestasi' => 'Prestasi', 'kompetisi' => 'Kompetisi', 'administrasi' => 'Administrasi', 'info' => 'Informasi'];

    public function index(Request $request)
    {
        $status = (string) $request->query('status');
        $term = trim((string) $request->query('q'));

        return view('admin.announcements.index', [
            'announcements' => Announcement::with('author')
                ->when($status === 'published', fn ($q) => $q->where('is_published', true))
                ->when($status === 'draft', fn ($q) => $q->where('is_published', false))
                ->when($term !== '', fn ($q) => $q->where('title', 'like', "%{$term}%"))
                ->latest('id')->paginate(12)->withQueryString(),
            'tabs' => ['' => ['Semua', Announcement::count()], 'published' => ['Tayang', Announcement::where('is_published', true)->count()], 'draft' => ['Draf', Announcement::where('is_published', false)->count()]],
            'status' => $status,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => new Announcement(['is_published' => true, 'category' => 'info', 'priority' => 'normal']), 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request, ActivityLogger $log): RedirectResponse
    {
        $a = Announcement::create($this->data($request) + ['created_by' => $request->user()->id]);
        $log->log($request->user(), 'announcement.created', "Membuat pengumuman: {$a->title}", $a);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman dibuat.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', ['announcement' => $announcement, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $oldAttachment = $announcement->attachment;
        $data = $this->data($request, $announcement);
        $announcement->update($data);
        if (($data['attachment'] ?? null) && $oldAttachment && $oldAttachment !== $data['attachment']) {
            Storage::disk('public')->delete($oldAttachment);
        }

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        if ($announcement->attachment) {
            Storage::disk('public')->delete($announcement->attachment);
        }
        $announcement->delete();

        return back()->with('success', 'Pengumuman dihapus.');
    }

    /** @return array<string,mixed> */
    private function data(Request $request, ?Announcement $current = null): array
    {
        $d = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'announcement_number' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'in:'.implode(',', array_keys(self::CATEGORIES))],
            'priority' => ['required', 'in:normal,important,urgent'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:today'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $base = Str::slug(($d['slug'] ?? '') ?: $d['title']) ?: 'pengumuman';
        $d['slug'] = $base;
        for ($i = 2; Announcement::where('slug', $d['slug'])->whereKeyNot($current?->id ?? 0)->exists(); $i++) {
            $d['slug'] = "{$base}-{$i}";
        }
        if ($request->hasFile('attachment')) {
            $d['attachment'] = $request->file('attachment')->store('announcements', 'public');
        } else {
            unset($d['attachment']);
        }

        return $d + ['is_published' => $request->boolean('is_published'), 'published_at' => $current?->published_at ?? now()];
    }
}
