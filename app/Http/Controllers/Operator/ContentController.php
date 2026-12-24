<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Aksi cepat untuk satu atau banyak berita/pengumuman sekaligus. */
class ContentController extends Controller
{
    public function bulk(Request $request, ActivityLogger $logger, string $type)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:publish,unpublish,delete,restore'],
        ]);
        $isNews = $type === 'berita';
        abort_if(! $isNews && $data['action'] === 'restore', 422);
        $query = $isNews ? News::withTrashed() : Announcement::query();
        $items = $query->whereKey($data['ids'])->get();

        foreach ($items as $item) {
            $publish = $data['action'] === 'publish';
            match ($data['action']) {
                'publish', 'unpublish' => $item->update($isNews
                    ? ['status' => $publish ? 'published' : 'draft', 'published_at' => $publish ? ($item->published_at ?? now()) : null]
                    : ['is_published' => $publish, 'published_at' => $item->published_at ?? now()]),
                'restore' => $item->restore(),
                'delete' => $this->remove($item),
            };
        }
        $label = ['publish' => 'diterbitkan', 'unpublish' => 'ditarik ke draf', 'delete' => 'dihapus', 'restore' => 'dipulihkan'][$data['action']];
        $logger->log($request->user(), "content.{$data['action']}", "{$items->count()} {$type} {$label}");

        return back()->with('success', "{$items->count()} {$type} {$label}.");
    }

    private function remove(News|Announcement $item): void
    {
        // Berita masuk Sampah; pengumuman dihapus permanen beserta lampirannya.
        if ($item instanceof Announcement && $item->attachment) {
            Storage::disk('public')->delete($item->attachment);
        }
        $item->delete();
    }
}
