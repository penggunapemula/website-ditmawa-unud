<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboards) {}

    public function redirect(Request $request)
    {
        return redirect()->route($request->user()->role->dashboardRoute());
    }

    public function admin()
    {
        return view('dashboard.admin.index', $this->dashboards->admin());
    }

    public function dosen(Request $request)
    {
        return view('dashboard.dosen.index', $this->dashboards->dosen($request->user()));
    }

    public function mahasiswa(Request $request)
    {
        return view('dashboard.mahasiswa.index', $this->dashboards->mahasiswa($request->user()));
    }
}
