<?php

namespace App\Modules\PKM\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Http\Requests\SavePkmSchemeRequest;

class PkmSchemeController extends Controller
{
    public function index()
    {
        return view('pkm::admin.schemes', ['schemes' => PkmScheme::orderBy('code')->get()]);
    }

    public function store(SavePkmSchemeRequest $request)
    {
        PkmScheme::create($request->validated());

        return back()->with('success', 'Skema ditambahkan.');
    }

    public function destroy(PkmScheme $scheme)
    {
        if (PkmTeam::where('scheme_id', $scheme->id)->exists()) {
            return back()->withErrors(['scheme' => 'Skema sudah dipakai tim, nonaktifkan saja.']);
        }
        $scheme->delete();

        return back()->with('success', 'Skema dihapus.');
    }
}
