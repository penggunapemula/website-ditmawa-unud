<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Http\Requests\SavePkmPeriodRequest;

class PkmPeriodController extends Controller
{
    public function index()
    {
        return view('pkm::admin.periods', ['periods' => PkmPeriod::latest('open_at')->get()]);
    }

    public function store(SavePkmPeriodRequest $request)
    {
        PkmPeriod::create($request->validated() + ['academic_year_id' => AcademicYear::current()?->id]);

        return back()->with('success', 'Periode ditambahkan.');
    }

    public function destroy(PkmPeriod $period)
    {
        if (PkmTeam::where('period_id', $period->id)->exists()) {
            return back()->withErrors(['period' => 'Periode sudah dipakai tim, tidak dapat dihapus.']);
        }
        $period->delete();

        return back()->with('success', 'Periode dihapus.');
    }
}
