<?php

namespace App\Modules\PKM\Controllers\Public;

use App\Enums\PkmStatus;
use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;

class PublicPkmController extends Controller
{
    public function index()
    {
        return view('modules.pkm.public.index', [
            'schemes' => PkmScheme::where('is_active', true)->orderBy('code')->get(),
            'periods' => PkmPeriod::open()->get(),
            'funded' => PkmSubmission::where('status', PkmStatus::Funded->value)->with('team.scheme')->latest('external_result_at')->limit(20)->get(),
        ]);
    }
}
