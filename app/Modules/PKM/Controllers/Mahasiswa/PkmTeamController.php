<?php

namespace App\Modules\PKM\Controllers\Mahasiswa;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Requests\StorePkmTeamRequest;
use App\Modules\PKM\Services\PkmTeamService;
use Illuminate\Http\Request;

class PkmTeamController extends Controller
{
    public function __construct(private PkmTeamService $service) {}

    public function index(Request $request)
    {
        $teams = PkmTeam::visibleTo($request->user())->with(['scheme', 'period', 'submission', 'supervisorUsers'])->latest()->paginate(10);

        return view('modules.pkm.mahasiswa.index', compact('teams'));
    }

    public function create(\App\Modules\PKM\Services\SupervisorEligibility $eligibility)
    {
        $schemes = PkmScheme::where('is_active', true)->orderBy('code')->get();
        $student = auth()->user()->load('studentProfile.studyProgram.faculty');

        return view('modules.pkm.mahasiswa.team-create', [
            'periods' => PkmPeriod::open()->get(),
            'schemes' => $schemes,
            // Dosen yang boleh dipilih per skema: satu fakultas dengan ketua tim + ditetapkan membimbing skema tersebut.
            'lecturersByScheme' => $eligibility->mapFor($schemes, $student),
            'faculty' => $student->studentProfile?->studyProgram?->faculty,
            'students' => User::role(UserRole::Mahasiswa)->where('id', '!=', auth()->id())->orderBy('name')->get(),
        ]);
    }

    public function store(StorePkmTeamRequest $request)
    {
        $team = $this->service->create($request->user(), $request->validated());

        return redirect()->route('pkm.mahasiswa.team.show', $team)->with('success', 'Tim PKM berhasil dibuat.');
    }

    public function show(PkmTeam $team)
    {
        $this->authorize('view', $team);
        $team->load(['scheme', 'period', 'leader', 'memberUsers', 'supervisorUsers', 'submission']);

        return view('modules.pkm.mahasiswa.team-show', compact('team'));
    }
}
