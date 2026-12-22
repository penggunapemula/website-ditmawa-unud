<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Faculty;
use App\Models\User;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\PKM\Enums\PkmStatus;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Modules\Prestasi\Models\Achievement;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/** Menyusun data dashboard per role agar controller dan Blade tetap tipis. */
class DashboardService
{
    /** @return array<string,mixed> */
    public function mahasiswa(User $user): array
    {
        $user->loadMissing('studentProfile.studyProgram.faculty');

        $hour = (int) now(config('kemahasiswaan.timezone'))->format('G');

        return [
            'user' => $user,
            'greeting' => match (true) { $hour < 11 => 'Selamat pagi', $hour < 15 => 'Selamat siang', $hour < 18 => 'Selamat sore', default => 'Selamat malam' },
            'stats' => [
                'achievements' => Achievement::visibleTo($user)->count(),
                'published' => Achievement::visibleTo($user)->published()->count(),
                'pkm' => PkmTeam::visibleTo($user)->count(),
                'guidance' => GuidanceSession::where('student_id', $user->id)->where('status', 'scheduled')->where('scheduled_at', '>=', now())->count(),
            ],
            'statusSummary' => Achievement::visibleTo($user)->get(['id', 'status'])
                ->groupBy(fn ($a) => $a->status->value)
                ->map(fn ($group) => ['status' => $group->first()->status, 'count' => $group->count()])->values(),
            'revisionAchievements' => Achievement::visibleTo($user)->whereIn('status', [AchievementStatus::RevisionLecturer->value, AchievementStatus::RevisionAdmin->value])->limit(4)->get(),
            'recentAchievements' => Achievement::visibleTo($user)->latest('updated_at')->limit(4)->get(),
            'activities' => ActivityLog::where('user_id', $user->id)->latest('id')->limit(6)->get(),
            'announcements' => Announcement::live()->limit(4)->get(),
            'openPeriod' => PkmPeriod::open()->orderBy('close_at')->first(),
            'nextGuidance' => GuidanceSession::with('lecturer')->where('student_id', $user->id)
                ->where('status', 'scheduled')->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->first(),
            'guidancePending' => GuidanceSession::where('student_id', $user->id)->where('status', 'requested')->count(),
        ];
    }

    /** @return array<string,mixed> */
    public function dosen(User $user): array
    {
        $pendingPkm = PkmSubmission::where('status', PkmStatus::WaitingLecturer->value)
            ->whereHas('team.supervisors', fn ($q) => $q->where('lecturer_id', $user->id));

        return [
            'user' => $user,
            'stats' => [
                'achievements' => Achievement::where('supervisor_id', $user->id)->where('status', AchievementStatus::WaitingLecturer->value)->count(),
                'pkm' => (clone $pendingPkm)->count(),
                'guidance' => GuidanceSession::where('lecturer_id', $user->id)->where('status', 'requested')->count(),
            ],
            'guidanceRequests' => GuidanceSession::with('student.studentProfile')->where('lecturer_id', $user->id)->where('status', 'requested')->orderBy('proposed_at')->limit(4)->get(),
            'schemes' => $user->pkmSchemes()->orderBy('code')->get(),
            'conversations' => Conversation::forUser($user)->with('latestMessage')->latest('updated_at')->limit(4)->get(),
            'pendingAchievements' => Achievement::with('student')->where('supervisor_id', $user->id)->where('status', AchievementStatus::WaitingLecturer->value)->latest('updated_at')->limit(4)->get(),
            'pendingPkm' => (clone $pendingPkm)->with('team')->latest('updated_at')->limit(4)->get(),
        ];
    }

    /** @return array<string,mixed> */
    public function admin(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => CarbonImmutable::now()->subMonths($i)->startOfMonth());
        $series = $months->map(fn ($m) => [
            'label' => $m->locale('id')->translatedFormat('M'),
            'prestasi' => Achievement::whereBetween('created_at', [$m, $m->endOfMonth()])->count(),
            'pkm' => PkmSubmission::whereBetween('created_at', [$m, $m->endOfMonth()])->count(),
        ]);

        $perFaculty = Achievement::query()
            ->join('student_profiles', 'student_profiles.user_id', '=', 'achievements.student_id')
            ->join('study_programs', 'study_programs.id', '=', 'student_profiles.study_program_id')
            ->select('study_programs.faculty_id', DB::raw('count(*) as total'), DB::raw("sum(case when achievements.status = 'approved' and achievements.published_at is not null then 1 else 0 end) as published"))
            ->groupBy('study_programs.faculty_id')->get()->keyBy('faculty_id');

        $byFaculty = Faculty::orderBy('name')->get()->map(fn (Faculty $f) => [
            'name' => $f->name,
            'total' => (int) ($perFaculty[$f->id]->total ?? 0),
            'published' => (int) ($perFaculty[$f->id]->published ?? 0),
        ]);

        return [
            'stats' => [
                'students' => User::where('role', UserRole::Mahasiswa->value)->count(),
                'lecturers' => User::where('role', UserRole::Dosen->value)->count(),
                'achievements' => Achievement::count(),
                'published' => Achievement::published()->count(),
                'pkm' => PkmSubmission::count(),
                'guidance' => GuidanceSession::count(),
            ],
            'queues' => [
                'achievementWaiting' => Achievement::where('status', AchievementStatus::WaitingAdmin->value)->count(),
                'pkmWaiting' => PkmSubmission::where('status', PkmStatus::WaitingAdmin->value)->count(),
                'pkmSelection' => PkmSubmission::whereIn('status', [PkmStatus::InternalSelection->value, PkmStatus::WaitingExternal->value])->count(),
            ],
            'series' => $series,
            'byFaculty' => $byFaculty,
            'activities' => ActivityLog::with('user')->latest('id')->limit(6)->get(),
        ];
    }
}
