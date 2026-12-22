<?php

namespace App\Modules\Surat\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Models\SignatoryAssignment;
use App\Modules\Surat\Requests\SaveSignatoryRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;

/** Penugasan resmi penandatangan: satu-satunya sumber kewenangan tanda tangan. */
class SignatoryController extends Controller
{
    public function index()
    {
        return view('modules.surat.admin.signatories', [
            'assignments' => SignatoryAssignment::with(['user.lecturerProfile', 'studyProgram', 'faculty', 'letterType'])->orderByDesc('is_active')->latest('id')->get(),
            'lecturers' => User::where('role', UserRole::Dosen->value)->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'programs' => StudyProgram::with('faculty')->orderBy('name')->get(),
            'faculties' => Faculty::orderBy('name')->get(),
            'types' => LetterType::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(SaveSignatoryRequest $request, ActivityLogger $log): RedirectResponse
    {
        $assignment = SignatoryAssignment::create($request->assignmentData());
        $log->log($request->user(), 'surat.signatory.assigned', "Menugaskan {$assignment->user->name} sebagai {$assignment->position_title}", $assignment);

        return back()->with('success', 'Penugasan penandatangan ditambahkan.');
    }

    public function update(SaveSignatoryRequest $request, SignatoryAssignment $signatory, ActivityLogger $log): RedirectResponse
    {
        $signatory->update($request->assignmentData());
        $log->log($request->user(), 'surat.signatory.updated', "Memperbarui penugasan {$signatory->user->name}", $signatory);

        return back()->with('success', 'Penugasan diperbarui.');
    }

    public function toggle(SignatoryAssignment $signatory, ActivityLogger $log): RedirectResponse
    {
        $signatory->update(['is_active' => ! $signatory->is_active]);
        $log->log(request()->user(), 'surat.signatory.toggled', ($signatory->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." penugasan {$signatory->user->name}", $signatory);

        return back()->with('success', $signatory->is_active ? 'Penugasan diaktifkan.' : 'Penugasan dinonaktifkan.');
    }
}
