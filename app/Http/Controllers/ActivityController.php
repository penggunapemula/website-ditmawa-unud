<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

/** Riwayat aktivitas: pengguna melihat miliknya; Admin melihat seluruhnya. */
class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = ActivityLog::with('user')->latest('id');

        if ($user->role === UserRole::Admin) {
            $query->when($request->filled('q'), fn ($q) => $q->where('description', 'like', '%'.$request->q.'%'));
        } else {
            $query->where('user_id', $user->id);
        }

        return view('activity.index', ['logs' => $query->paginate(20)->withQueryString(), 'isAdmin' => $user->role === UserRole::Admin]);
    }
}
