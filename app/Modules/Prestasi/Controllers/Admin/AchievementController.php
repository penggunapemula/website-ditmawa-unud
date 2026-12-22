<?php

namespace App\Modules\Prestasi\Controllers\Admin;

use App\Enums\AchievementStatus;
use App\Http\Controllers\Controller;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $achievements = Achievement::query()
            ->where('status', '!=', AchievementStatus::Draft->value)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))
            ->with(['student', 'category', 'level'])->latest()->paginate(15)->withQueryString();

        return view('modules.prestasi.admin.index', ['achievements' => $achievements, 'statuses' => AchievementStatus::cases()]);
    }

    public function show(Achievement $achievement)
    {
        $this->authorize('view', $achievement);
        $achievement->load(['category', 'level', 'student', 'supervisor', 'memberUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('modules.prestasi.admin.show', compact('achievement'));
    }
}
