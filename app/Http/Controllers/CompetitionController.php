<?php
namespace App\Http\Controllers;

use App\Models\{Competition, CompetitionRegistration as Reg};
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

class CompetitionController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        abort_unless(in_array($u->role->value, ['admin', 'mahasiswa']), 403);
        $admin = $u->role->value === 'admin';

        return view('competitions', [
            'admin' => $admin,
            'competitions' => Competition::withCount('registrations')->orderBy('close_at')->get(),
            'registrations' => Reg::with('competition', 'user')->when(! $admin, fn ($q) => $q->where('user_id', $u->id))->latest()->get(),
        ]);
    }

    public function store(Request $r)
    {
        Competition::create($r->validate([
            'name' => 'required|max:150', 'year' => 'required|integer|between:2020,2100', 'level' => 'required|max:50',
            'mode' => 'required|in:tim,individu', 'description' => 'nullable|max:1000', 'open_at' => 'required|date',
            'close_at' => 'required|date|after_or_equal:open_at', 'target' => 'required|integer|min:1',
        ]));

        return back()->with('success', 'Kompetisi ditambahkan.');
    }

    public function register(Request $r, Competition $competition)
    {
        abort_unless($competition->isOpen(), 422, 'Pendaftaran tidak dibuka.');
        $old = $competition->registrations()->where('user_id', $r->user()->id)->first();
        if ($old && $old->status !== 'RETURNED') {
            return back()->with('error', 'Anda sudah terdaftar pada kompetisi ini.');
        }
        $data = $r->validate([
            'title' => 'required|max:200', 'members' => ($competition->mode === 'tim' ? 'required' : 'nullable').'|max:1000',
            'file' => 'required|file|mimes:pdf|max:5120',
        ]);
        // Versi lama tidak ditimpa: berkas baru disimpan terpisah, riwayat mencatat semuanya.
        $path = $r->file('file')->store('competitions', 'local');
        $history = [...($old->history ?? []), $this->entry($r, 'SUBMITTED_INTERNAL', null, $path)];
        $competition->registrations()->updateOrCreate(['user_id' => $r->user()->id], [
            'title' => $data['title'], 'members' => $data['members'] ?? null, 'file_path' => $path,
            'status' => 'SUBMITTED_INTERNAL', 'history' => $history,
        ]);

        return back()->with('success', 'Pendaftaran terkirim.');
    }

    public function advance(Request $r, Reg $registration, ActivityLogger $log)
    {
        $data = $r->validate([
            'status' => 'required|in:'.implode(',', Reg::FLOW[$registration->status] ?: ['-']),
            // Catatan wajib saat mengembalikan berkas dan sebagai bukti kirim nasional.
            'note' => 'required_if:status,RETURNED,SUBMITTED_NATIONAL|nullable|max:500',
        ]);
        if ($data['status'] === 'REVIEW_COMPLETED' && (! $registration->reviews()->exists() || $registration->reviews()->whereNull('submitted_at')->exists())) {
            return back()->with('error', 'Semua reviewer harus mengirim nilai lebih dulu.')->withErrors(['status' => 'Penilaian belum lengkap.']);
        }
        DB::transaction(function () use ($r, $registration, $data, $log) {
            $registration->update(['status' => $data['status'], 'history' => [...$registration->history, $this->entry($r, $data['status'], $data['note'] ?? null)]]);
            $label = Reg::LABEL[$data['status']];
            $log->log($r->user(), 'competition.status', "{$registration->title}: {$label}", $registration);
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(), 'type' => 'competition', 'notifiable_type' => $registration->user->getMorphClass(),
                'notifiable_id' => $registration->user_id, 'created_at' => now(), 'updated_at' => now(),
                'data' => json_encode(['title' => 'Status kompetisi: '.$label, 'message' => $registration->title, 'url' => route('competitions.index')]),
            ]);
        });

        return back()->with('success', 'Status diperbarui.');
    }

    public function file(Request $r, Reg $registration)
    {
        abort_unless($r->user()->role->value === 'admin' || $registration->user_id === $r->user()->id || $registration->reviews()->where('reviewer_id', $r->user()->id)->exists(), 403);

        return Storage::disk('local')->download($registration->file_path);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kompetisi', 'Judul', 'Mahasiswa', 'Status']);
            foreach (Reg::with('competition', 'user')->get() as $x) {
                // Awalan kutip mencegah formula berbahaya saat dibuka di spreadsheet.
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, [$x->competition->name, $x->title, $x->user->name, Reg::LABEL[$x->status]]));
            }
        }, 'peserta-kompetisi.csv');
    }

    public function portfolio(Request $r)
    {
        return view('portfolio', [
            'me' => $r->user(),
            'achievements' => \App\Modules\Prestasi\Models\Achievement::where('student_id', $r->user()->id)->where('status', \App\Modules\Prestasi\Enums\AchievementStatus::Approved)->latest('event_date')->get(),
            'registrations' => Reg::with('competition')->where('user_id', $r->user()->id)->latest()->get(),
        ]);
    }

    private function entry(Request $r, string $status, ?string $note, ?string $file = null): array
    {
        return ['status' => $status, 'by' => $r->user()->name, 'at' => now()->format('d M Y H:i'), 'note' => $note, 'file' => $file];
    }
}
