<?php

namespace App\Modules\Surat\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Enums\StepActor;
use App\Modules\Surat\Models\LetterTemplate;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Requests\SaveLetterTypeRequest;
use App\Modules\Surat\Requests\SaveWorkflowRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/** Pengelolaan jenis surat dan alur persetujuannya (Admin). */
class LetterTypeController extends Controller
{
    public function index()
    {
        return view('modules.surat.admin.letter-types', [
            'types' => LetterType::withCount(['submissions', 'workflows'])->with('workflows')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('modules.surat.admin.letter-type-form', ['type' => new LetterType(['is_active' => true]), 'templates' => LetterTemplate::orderBy('name')->get()]);
    }

    public function store(SaveLetterTypeRequest $request, ActivityLogger $log): RedirectResponse
    {
        $type = DB::transaction(function () use ($request) {
            $type = LetterType::create($request->typeData());
            // Alur awal sederhana (periksa Prodi → tanda tangan Kaprodi); dapat diubah di halaman alur.
            $type->workflows()->createMany([
                ['step_order' => 1, 'actor' => StepActor::ProdiReview->value, 'label' => StepActor::ProdiReview->label()],
                ['step_order' => 2, 'actor' => StepActor::ProdiSign->value, 'label' => StepActor::ProdiSign->label()],
            ]);

            return $type;
        });
        $log->log($request->user(), 'surat.type.created', "Membuat jenis surat {$type->name}", $type);

        return redirect()->route('surat.admin.types.workflow', $type)->with('success', 'Jenis surat dibuat. Atur alur persetujuannya.');
    }

    public function edit(LetterType $type)
    {
        return view('modules.surat.admin.letter-type-form', ['type' => $type, 'templates' => LetterTemplate::orderBy('name')->get()]);
    }

    public function update(SaveLetterTypeRequest $request, LetterType $type, ActivityLogger $log): RedirectResponse
    {
        $type->update($request->typeData());
        $log->log($request->user(), 'surat.type.updated', "Memperbarui jenis surat {$type->name}", $type);

        return redirect()->route('surat.admin.types.index')->with('success', 'Jenis surat diperbarui. Pengajuan yang sedang berjalan tidak terpengaruh.');
    }

    public function toggle(LetterType $type): RedirectResponse
    {
        $type->update(['is_active' => ! $type->is_active]);

        return back()->with('success', $type->is_active ? 'Jenis surat diaktifkan.' : 'Jenis surat dinonaktifkan.');
    }

    public function workflow(LetterType $type)
    {
        return view('modules.surat.admin.workflows', [
            'type' => $type->load('workflows'),
            'actors' => StepActor::cases(),
            'inFlight' => $type->submissions()->where('status', 'in_process')->count(),
        ]);
    }

    /** Mengganti alur. Ditolak bila masih ada pengajuan berjalan agar posisi tahapnya tidak rusak. */
    public function updateWorkflow(SaveWorkflowRequest $request, LetterType $type, ActivityLogger $log): RedirectResponse
    {
        if ($type->submissions()->where('status', 'in_process')->exists()) {
            return back()->withErrors(['steps' => 'Alur tidak dapat diubah selama masih ada pengajuan yang sedang diproses untuk jenis surat ini.']);
        }

        DB::transaction(function () use ($request, $type) {
            $type->workflows()->delete();
            foreach (array_values($request->input('steps')) as $i => $actor) {
                $type->workflows()->create(['step_order' => $i + 1, 'actor' => $actor, 'label' => StepActor::from($actor)->label()]);
            }
        });
        $log->log($request->user(), 'surat.workflow.updated', "Mengubah alur {$type->name}", $type);

        return redirect()->route('surat.admin.types.index')->with('success', 'Alur persetujuan diperbarui.');
    }
}
