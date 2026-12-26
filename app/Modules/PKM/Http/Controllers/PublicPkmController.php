<?php

namespace App\Modules\PKM\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Flow;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;

class PublicPkmController extends Controller
{
    public function index()
    {
        return view('public.pkm', [
            'schemes' => PkmScheme::where('is_active', true)->orderBy('code')->get(),
            'period' => PkmPeriod::open()->first(),
            'byScheme' => PkmSubmission::with('team.scheme')->get()->countBy(fn ($s) => $s->team?->scheme?->code),
            'funded' => PkmSubmission::where('status', 'funded')->count(),
            'flow' => Flow::where('program', 'PKM')->where('is_published', true)->first(),
        ]);
    }
}
