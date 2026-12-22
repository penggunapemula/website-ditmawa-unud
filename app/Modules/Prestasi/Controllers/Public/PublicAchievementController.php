<?php

namespace App\Modules\Prestasi\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Http\Request;

class PublicAchievementController extends Controller
{
    public function index(Request $request)
    {
        $achievements = Achievement::published()
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->with(['student', 'category', 'level'])->latest('published_at')->paginate(12)->withQueryString();

        return view('modules.prestasi.public.index', compact('achievements'));
    }

    public function show(Achievement $achievement)
    {
        abort_unless($achievement->published_at && $achievement->status->value === 'approved', 404);
        $achievement->load(['category', 'level', 'student', 'memberUsers']);

        return view('modules.prestasi.public.show', compact('achievement'));
    }
}
