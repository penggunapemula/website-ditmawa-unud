<?php

namespace App\Modules\Prestasi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Http\Request;

class PublicAchievementController extends Controller
{
    public function index(Request $request)
    {
        $items = Achievement::published()->with(['level', 'category'])
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('title', 'like', "%{$t}%")->orWhere('participant_name', 'like', "%{$t}%")))
            ->when($request->query('tingkat'), fn ($q, $v) => $q->where('level_id', $v))
            ->when($request->query('kategori'), fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->query('fakultas'), fn ($q, $v) => $q->where('faculty', $v))
            ->when($request->query('tahun'), fn ($q, $v) => $q->whereYear('event_date', (int) $v));
        match ($request->query('urut')) {
            'lama' => $items->orderBy('event_date'),
            'nama' => $items->orderBy('title'),
            default => $items->orderByDesc('event_date'),
        };

        return view('public.achievements.index', [
            'items' => $items->paginate(12)->withQueryString(),
            'levels' => AchievementLevel::orderBy('sort_order')->get(),
            'categories' => AchievementCategory::orderBy('name')->get(),
            'years' => Achievement::published()->pluck('event_date')->map->year->unique()->sortDesc(),
        ]);
    }

    public function show(Achievement $achievement)
    {
        abort_unless($achievement->published_at && $achievement->status->value === 'approved', 404);

        return view('public.achievements.show', ['item' => $achievement->load(['level', 'category']), 'story' => Story::live()->where('achievement_id', $achievement->id)->first(), 'others' => Achievement::published()->whereKeyNot($achievement->id)->whereNotNull('photo')->latest('event_date')->take(11)->get()]);
    }
}
