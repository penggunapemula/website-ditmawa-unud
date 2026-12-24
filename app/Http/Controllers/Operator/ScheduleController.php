<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;

/** Jadwal pendaftaran yang tampil di Beranda dan Layanan. */
class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        return view('operator.schedule', [
            'items' => Competition::withCount('registrations')->orderByDesc('close_at')->get(),
            'edit' => Competition::find($request->integer('edit')),
        ]);
    }

    public function save(Request $request, ?Competition $competition = null)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'year' => ['required', 'integer', 'between:2020,2100'],
            'mode' => ['required', 'in:tim,individu'],
            'open_at' => ['required', 'date'],
            'close_at' => ['required', 'date', 'after_or_equal:open_at'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        ($competition ?? new Competition)->fill($data)->save();

        return redirect()->route('operator.schedule.index')->with('success', 'Jadwal disimpan.');
    }

    public function destroy(Competition $competition)
    {
        if ($competition->registrations()->exists()) {
            return back()->withErrors(['name' => 'Jadwal yang sudah memiliki pendaftar tidak bisa dihapus.']);
        }
        $competition->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }
}
