<?php

namespace App\Modules\Prestasi\Controllers\Mahasiswa;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use App\Modules\Prestasi\Requests\StoreAchievementRequest;
use App\Modules\Prestasi\Requests\UpdateAchievementRequest;
use App\Modules\Prestasi\Services\AchievementService;
use Illuminate\Http\Request;

class AchievementSubmissionController extends Controller
{
    public function __construct(private AchievementService $service) {}

    public function index(Request $request)
    {
        $achievements = Achievement::visibleTo($request->user())->with(['category', 'level'])->latest()->paginate(10);

        return view('modules.prestasi.mahasiswa.index', compact('achievements'));
    }

    public function create()
    {
        return view('modules.prestasi.mahasiswa.create', $this->formData());
    }

    public function store(StoreAchievementRequest $request)
    {
        $achievement = $this->service->create($request->user(), $request->validated(), $request->file('documents', []));

        return redirect()->route('prestasi.mahasiswa.show', $achievement)->with('success', 'Prestasi disimpan sebagai draft.');
    }

    public function show(Achievement $achievement)
    {
        $this->authorize('view', $achievement);
        $achievement->load(['category', 'level', 'student', 'supervisor', 'memberUsers', 'documents', 'verifications.verifier', 'histories.changer']);

        return view('modules.prestasi.mahasiswa.show', compact('achievement'));
    }

    public function edit(Achievement $achievement)
    {
        $this->authorize('update', $achievement);
        $achievement->load(['memberUsers', 'documents']);

        return view('modules.prestasi.mahasiswa.edit', $this->formData() + compact('achievement'));
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement)
    {
        $this->authorize('update', $achievement);
        $this->service->update($achievement, $request->user(), $request->validated(), $request->file('documents', []));

        return redirect()->route('prestasi.mahasiswa.show', $achievement)->with('success', 'Data prestasi diperbarui.');
    }

    public function submit(Request $request, Achievement $achievement)
    {
        $this->authorize('submit', $achievement);
        $this->service->submit($achievement, $request->user());

        return redirect()->route('prestasi.mahasiswa.show', $achievement)->with('success', 'Pengajuan dikirim untuk diverifikasi.');
    }

    private function formData(): array
    {
        return [
            'categories' => AchievementCategory::where('is_active', true)->orderBy('name')->get(),
            'levels' => AchievementLevel::orderBy('sort_order')->get(),
            'lecturers' => User::role(UserRole::Dosen)->orderBy('name')->get(),
            'students' => User::role(UserRole::Mahasiswa)->where('id', '!=', auth()->id())->orderBy('name')->get(),
        ];
    }
}
