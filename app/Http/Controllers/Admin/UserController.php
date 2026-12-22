<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\PKM\Models\PkmScheme;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Pengelolaan pengguna dan role. */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->when(UserRole::tryFrom((string) $request->role), fn ($q, $r) => $q->where('role', $r->value))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => UserRole::cases()]);
    }

    public function create()
    {
        return view('admin.users.form', $this->formData(new User(['is_active' => true, 'role' => UserRole::Mahasiswa])));
    }

    public function store(Request $request, ActivityLogger $log): RedirectResponse
    {
        $data = $this->validated($request, null);
        $user = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'], 'role' => $data['role'], 'is_active' => $data['is_active']]);
            $this->syncProfile($user, $data);

            return $user;
        });
        $log->log($request->user(), 'user.created', "Membuat akun {$user->email} ({$user->role->label()})", $user);

        return redirect()->route('admin.users.index')->with('success', 'Akun dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', $this->formData($user->load(['studentProfile', 'lecturerProfile'])));
    }

    public function update(Request $request, User $user, ActivityLogger $log): RedirectResponse
    {
        $data = $this->validated($request, $user);
        // Admin tidak boleh menurunkan/menonaktifkan akunnya sendiri (mencegah terkunci).
        if ($user->id === $request->user()->id && ($data['role'] !== UserRole::Admin->value || ! $data['is_active'])) {
            return back()->withInput()->withErrors(['role' => 'Anda tidak dapat mengubah role atau menonaktifkan akun Anda sendiri.']);
        }

        DB::transaction(function () use ($user, $data) {
            $payload = ['name' => $data['name'], 'email' => $data['email'], 'role' => $data['role'], 'is_active' => $data['is_active']];
            if (filled($data['password'] ?? null)) {
                $payload['password'] = $data['password'];
            }
            $user->update($payload);
            $this->syncProfile($user, $data);
        });
        $log->log($request->user(), 'user.updated', "Memperbarui akun {$user->email}", $user);

        return redirect()->route('admin.users.index')->with('success', 'Akun diperbarui.');
    }

    /** @return array<string,mixed> */
    private function validated(Request $request, ?User $user): array
    {
        $role = UserRole::tryFrom((string) $request->input('role'));
        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
            'phone' => ['nullable', 'string', 'max:20'],
            'nim' => [Rule::requiredIf($role === UserRole::Mahasiswa), 'nullable', 'string', 'max:30', Rule::unique('student_profiles', 'nim')->ignore($user?->studentProfile?->id)],
            'entry_year' => ['nullable', 'integer', 'between:2000,2100'],
            'study_program_id' => [Rule::requiredIf($role === UserRole::Mahasiswa), 'nullable', 'exists:study_programs,id'],
            'faculty_id' => [Rule::requiredIf($role === UserRole::Dosen), 'nullable', 'exists:faculties,id'],
            'nidn' => ['nullable', 'string', 'max:30', Rule::unique('lecturer_profiles', 'nidn')->ignore($user?->lecturerProfile?->id)],
            'position' => ['nullable', 'string', 'max:150'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'pkm_scheme_ids' => ['nullable', 'array'],
            'pkm_scheme_ids.*' => ['integer', 'exists:pkm_schemes,id'],
        ];

        return $request->validate($rules) + ['is_active' => $request->boolean('is_active')];
    }

    /** Profil mengikuti role; profil role lama tidak dihapus agar riwayat data tetap aman. */
    private function syncProfile(User $user, array $d): void
    {
        $role = UserRole::from($d['role']);
        match ($role) {
            UserRole::Mahasiswa => $user->studentProfile()->updateOrCreate([], ['nim' => $d['nim'], 'study_program_id' => $d['study_program_id'], 'entry_year' => $d['entry_year'] ?? now()->year, 'phone' => $d['phone'] ?? null]),
            UserRole::Dosen => $this->syncLecturer($user, $d),
            default => null,
        };
    }

    /** Profil dosen + skema PKM yang dapat dibimbing (dasar pemilihan dosen pembimbing). */
    private function syncLecturer(User $user, array $d): void
    {
        $user->lecturerProfile()->updateOrCreate([], ['nidn' => $d['nidn'] ?? null, 'faculty_id' => $d['faculty_id'], 'expertise' => $d['expertise'] ?? null, 'phone' => $d['phone'] ?? null]);
        $user->pkmSchemes()->sync($d['pkm_scheme_ids'] ?? []);
    }

    /** @return array<string,mixed> */
    private function formData(User $user): array
    {
        return ['user' => $user, 'schemes' => PkmScheme::orderBy('code')->get(), 'roles' => UserRole::cases(), 'programs' => StudyProgram::with('faculty')->orderBy('name')->get(), 'faculties' => Faculty::orderBy('name')->get()];
    }
}
