<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Modules\PKM\Enums\PkmStatus;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Laporan prestasi & PKM untuk Admin, dengan ekspor CSV (dibuka di Excel). */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $achievements = $this->achievementsQuery($filters);
        $pkm = $this->pkmQuery($filters);

        return view('reports.index', [
            'filters' => $filters,
            'faculties' => Faculty::orderBy('name')->get(),
            'programs' => StudyProgram::orderBy('name')->get(),
            'statuses' => AchievementStatus::cases(),
            'summary' => [
                'total' => (clone $achievements)->count(),
                'published' => (clone $achievements)->published()->count(),
                'waiting' => (clone $achievements)->whereIn('status', [AchievementStatus::WaitingLecturer->value, AchievementStatus::WaitingAdmin->value])->count(),
                'pkm' => (clone $pkm)->count(),
            ],
            'byCategory' => (clone $achievements)->selectRaw('category_id, count(*) as total')->groupBy('category_id')->with('category')->orderByDesc('total')->get(),
            'byLevel' => (clone $achievements)->selectRaw('level_id, count(*) as total')->groupBy('level_id')->with('level')->orderByDesc('total')->get(),
            'achievementsByStatus' => (clone $achievements)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'pkmByStatus' => (clone $pkm)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'rows' => (clone $achievements)->with(['student.studentProfile.studyProgram', 'category', 'level'])->latest('event_date')->paginate(15)->withQueryString(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->achievementsQuery($this->filters($request))
            ->with(['student.studentProfile.studyProgram.faculty', 'category', 'level'])->latest('event_date');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Judul', 'Penyelenggara', 'Kategori', 'Tingkat', 'Peringkat', 'Tanggal', 'Nama', 'NIM', 'Program Studi', 'Fakultas', 'Status']);
            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $a) {
                    $profile = $a->student->studentProfile;
                    fputcsv($out, array_map([$this, 'safeCell'], [
                        $a->title, $a->organizer, $a->category?->name, $a->level?->name, $a->rank, $a->event_date?->format('Y-m-d'),
                        $a->student->name, $profile?->nim, $profile?->studyProgram?->name, $profile?->studyProgram?->faculty?->name, $a->status->label(),
                    ]));
                }
            });
            fclose($out);
        }, 'laporan-prestasi-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array<string,mixed> */
    private function filters(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from'],
            'faculty' => ['nullable', 'integer'], 'program' => ['nullable', 'integer'], 'status' => ['nullable', 'string'],
        ]);
        $filters['from'] ??= now()->startOfYear()->toDateString();
        $filters['to'] ??= now()->toDateString();

        return $filters;
    }

    private function achievementsQuery(array $f)
    {
        return Achievement::query()
            ->whereBetween('event_date', [$f['from'], $f['to']])
            ->when(! empty($f['program']), fn ($q) => $q->whereHas('student.studentProfile', fn ($p) => $p->where('study_program_id', $f['program'])))
            ->when(! empty($f['faculty']), fn ($q) => $q->whereHas('student.studentProfile.studyProgram', fn ($p) => $p->where('faculty_id', $f['faculty'])))
            ->when(! empty($f['status']) && AchievementStatus::tryFrom($f['status']), fn ($q) => $q->where('status', $f['status']));
    }

    private function pkmQuery(array $f)
    {
        return PkmSubmission::query()->whereBetween('created_at', [$f['from'].' 00:00:00', $f['to'].' 23:59:59']);
    }

    /** Mencegah formula injection pada Excel. */
    private function safeCell(mixed $value): mixed
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
