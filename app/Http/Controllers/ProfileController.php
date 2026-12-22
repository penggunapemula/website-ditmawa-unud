<?php

namespace App\Http\Controllers;

use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load(['studentProfile.studyProgram.faculty', 'lecturerProfile.faculty']);

        return view('profile.show', ['user' => $user]);
    }

    public function update(Request $request, ActivityLogger $log): RedirectResponse
    {
        $data = $request->validate(['phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]*$/']]);
        $user = $request->user();
        $profile = $user->studentProfile ?? $user->lecturerProfile;
        $profile?->update(['phone' => $data['phone'] ?? null]);
        $log->log($user, 'profile.updated', 'Memperbarui profil');

        return back()->with('success', 'Profil diperbarui.');
    }

    public function password(Request $request, ActivityLogger $log): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);
        $log->log($request->user(), 'profile.password', 'Mengganti kata sandi');

        return back()->with('success', 'Kata sandi berhasil diganti.');
    }
}
