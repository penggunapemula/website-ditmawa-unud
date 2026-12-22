<?php

namespace App\Http\Controllers;

use App\Models\CompetitionRegistration as Registration;
use App\Models\BudgetItem;
use App\Models\Competition;
use App\Models\Expense;
use App\Models\ProgressReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompetitionDetailController extends Controller
{
    /** Rincian terkunci selama pemeriksaan/penilaian dan setelah berakhir. */
    private const LOCKED = ['ADMIN_REVIEW', 'ADMIN_APPROVED', 'UNDER_REVIEW', 'REVIEW_COMPLETED', 'NOT_SELECTED_INTERNAL', 'CLOSED'];

    public function show(Request $request, Registration $registration)
    {
        $user = $request->user();
        $owner = $registration->user_id === $user->id;
        $this->authorizeView($request, $registration);

        return view('competition-detail', [
            'registration' => $registration,
            'fields' => $this->fields($registration),
            'editable' => $owner && ! in_array($registration->status, self::LOCKED, true),
        ]);
    }

    public function update(Request $request, Registration $registration)
    {
        abort_unless($registration->user_id === $request->user()->id && ! in_array($registration->status, self::LOCKED, true), 403);
        $rules = [];
        foreach ($this->fields($registration) as $key => [$label, $type]) {
            $rules["details.$key"] = $type === 'n' ? 'nullable|numeric|min:0' : 'nullable|string|max:'.($type === 's' ? 200 : 3000);
        }
        $registration->update(['details' => $request->validate($rules)['details'] ?? []]);

        return back()->with('success', 'Rincian disimpan.');
    }

    public function addMember(Request $request, Registration $registration)
    {
        $this->authorizeOwner($request, $registration, ['SUBMITTED_INTERNAL', 'RETURNED']);
        $email = $request->validate(['email' => 'required|email'])['email'];
        $member = User::where('email', $email)->where('role', 'mahasiswa')->first();
        $fail = fn (string $message) => throw ValidationException::withMessages(['email' => $message]);
        if (! $member) $fail('Mahasiswa dengan email ini tidak ditemukan.');

        $taken = Registration::where('competition_id', $registration->competition_id)
            ->where(fn ($q) => $q->where('user_id', $member->id)->orWhereHas('teamMembers', fn ($m) => $m->whereKey($member->id)))
            ->exists();
        if ($taken) $fail('Mahasiswa ini sudah berada di tim pada kompetisi yang sama.');

        $name = strtoupper($registration->competition->name);
        foreach (config('competition_team') as $program => $max) {
            if (str_contains($name, $program) && $registration->teamMembers()->count() + 1 >= $max) $fail("Maksimal $max peserta termasuk ketua.");
        }
        $registration->teamMembers()->attach($member->id);

        return back()->with('success', 'Anggota ditambahkan.');
    }

    public function removeMember(Request $request, Registration $registration, User $user)
    {
        $this->authorizeOwner($request, $registration, ['SUBMITTED_INTERNAL', 'RETURNED']);
        $registration->teamMembers()->detach($user->id);

        return back()->with('success', 'Anggota dihapus.');
    }

    public function addReport(Request $request, Registration $registration)
    {
        $this->authorizeOwner($request, $registration);
        abort_if(in_array($registration->status, ['CLOSED', 'NOT_SELECTED_INTERNAL'], true), 403);
        $data = $request->validate([
            'note' => 'required|string|max:3000',
            'percent' => ['nullable', 'integer', 'in:30,60,90,100', Rule::unique('progress_reports')->where('competition_registration_id', $registration->id)],
            'evidence' => 'required_with:percent|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);
        $previous = [60 => 30, 90 => 60, 100 => 90][$data['percent'] ?? 0] ?? null;
        if ($previous && ! $registration->reports()->where('percent', $previous)->exists()) {
            throw ValidationException::withMessages(['percent' => "Kirim milestone $previous% terlebih dahulu."]);
        }
        $registration->reports()->create([
            'note' => $data['note'],
            'percent' => $data['percent'] ?? null,
            'file_path' => $request->file('evidence')?->store('progress', 'local'),
        ]);

        return back()->with('success', 'Laporan tersimpan.');
    }

    public function evidence(Request $request, Registration $registration, ProgressReport $report)
    {
        $this->authorizeView($request, $registration);
        abort_unless($report->competition_registration_id === $registration->id && $report->file_path, 404);

        return Storage::disk('local')->download($report->file_path);
    }

    public function addBudget(Request $request, Registration $registration)
    {
        $this->authorizeOwner($request, $registration);
        abort_if(in_array($registration->status, self::LOCKED, true), 403);
        $registration->budgetItems()->create($request->validate([
            'name' => 'required|string|max:200',
            'planned' => 'required|integer|min:1|max:1000000000',
        ]));

        return back()->with('success', 'Pos anggaran ditambahkan.');
    }

    public function addExpense(Request $request, Registration $registration, BudgetItem $item)
    {
        $this->authorizeOwner($request, $registration, ['IMPLEMENTATION', 'ACHIEVEMENT_PENDING', 'ACHIEVEMENT_VERIFIED']);
        abort_unless($item->competition_registration_id === $registration->id, 404);
        $data = $request->validate([
            'amount' => 'required|integer|min:1',
            'spent_at' => 'required|date|before_or_equal:today',
            'receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);
        if ($item->expenses()->sum('amount') + $data['amount'] > $item->planned) {
            throw ValidationException::withMessages(['amount' => 'Realisasi melebihi sisa anggaran pos ini.']);
        }
        $item->expenses()->create([
            'amount' => $data['amount'],
            'spent_at' => $data['spent_at'],
            'file_path' => $request->file('receipt')->store('receipts', 'local'),
        ]);

        return back()->with('success', 'Realisasi dicatat.');
    }

    public function verifyExpense(Request $request, Expense $expense)
    {
        abort_unless($request->user()->role->value === 'admin', 403);
        if (! $expense->verified_at) {
            $expense->update(['verified_at' => now(), 'verified_by' => $request->user()->id]);
        }

        return back()->with('success', 'Realisasi diverifikasi.');
    }

    public function receipt(Request $request, Expense $expense)
    {
        $this->authorizeView($request, $expense->item->registration);

        return Storage::disk('local')->download($expense->file_path);
    }

    public function requestRecognition(Request $request, Registration $registration)
    {
        $this->authorizeOwner($request, $registration, ['ACHIEVEMENT_VERIFIED']);
        abort_if($registration->recognition, 422, 'Rekognisi sudah diajukan.');
        $registration->recognition()->create($request->validate(['request' => 'required|string|max:2000']));

        return back()->with('success', 'Permohonan rekognisi diajukan.');
    }

    public function decideRecognition(Request $request, Registration $registration)
    {
        abort_unless($request->user()->role->value === 'admin', 403);
        $recognition = $registration->recognition;
        abort_unless($recognition && $recognition->status === 'Diajukan', 422);
        $data = $request->validate(['status' => 'required|in:Disetujui,Ditolak', 'response' => 'required|string|max:2000']);
        $recognition->update($data + ['decided_by' => $request->user()->id]);

        return back()->with('success', 'Keputusan rekognisi dicatat.');
    }

    public function recap(Request $request)
    {
        abort_unless($request->user()->role->value === 'admin', 403);

        return view('competition-recap', [
            'competitions' => Competition::with('registrations.budgetItems.expenses', 'registrations.recognition')->orderByDesc('year')->get(),
        ]);
    }

    private function authorizeView(Request $request, Registration $registration): void
    {
        $user = $request->user();
        abort_unless($registration->user_id === $user->id || $user->role->value === 'admin'
            || $registration->teamMembers()->whereKey($user->id)->exists()
            || $registration->reviews()->where('reviewer_id', $user->id)->exists(), 403);
    }

    private function authorizeOwner(Request $request, Registration $registration, ?array $statuses = null): void
    {
        abort_unless($registration->user_id === $request->user()->id && (! $statuses || in_array($registration->status, $statuses, true)), 403);
    }

    private function fields(Registration $registration): array
    {
        $name = strtoupper($registration->competition->name);
        foreach (config('competition_fields') as $program => $fields) {
            if (str_contains($name, $program)) {
                $out = [];
                foreach ($fields as $field) {
                    [$label, $type] = [substr($field, 0, -2), substr($field, -1)];
                    $out[\Illuminate\Support\Str::slug($label, '_')] = [$label, $type];
                }

                return $out;
            }
        }

        return [];
    }
}
