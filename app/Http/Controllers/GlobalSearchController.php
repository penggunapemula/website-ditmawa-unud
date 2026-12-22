<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Http\Request;

/** Pencarian lintas modul yang selalu dibatasi hak akses pengguna. */
class GlobalSearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $term = trim((string) $request->query('q'));
        $results = ['achievements' => collect(), 'pkm' => collect(), 'people' => collect()];

        if (mb_strlen($term) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';


            $achievements = Achievement::query()->where('title', 'like', $like);
            match ($user->role) {
                UserRole::Mahasiswa => $achievements->visibleTo($user),
                UserRole::Dosen => $achievements->where('supervisor_id', $user->id),
                UserRole::Admin => null,
                default => $achievements->published(),
            };
            $results['achievements'] = $achievements->limit(8)->get();

            if (in_array($user->role, [UserRole::Admin, UserRole::Dosen, UserRole::Mahasiswa], true)) {
                $pkm = PkmSubmission::query()->where('title', 'like', $like);
                match ($user->role) {
                    UserRole::Mahasiswa => $pkm->whereHas('team', fn ($q) => $q->visibleTo($user)),
                    UserRole::Dosen => $pkm->whereHas('team.supervisors', fn ($q) => $q->where('lecturer_id', $user->id)),
                    default => null,
                };
                $results['pkm'] = $pkm->limit(8)->get();
            }

            // Data mahasiswa hanya dapat dicari Admin.
            if ($user->role === UserRole::Admin) {
                $people = User::with('studentProfile.studyProgram')->where('role', UserRole::Mahasiswa->value)
                    ->where(fn ($q) => $q->where('name', 'like', $like)->orWhereHas('studentProfile', fn ($p) => $p->where('nim', 'like', $like)));
                $results['people'] = $people->limit(8)->get();
            }
        }

        return view('search.index', ['term' => $term, 'results' => $results]);
    }
}
