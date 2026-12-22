<?php

namespace App\Http\Controllers;

use App\Modules\PKM\Models\PkmDocument;
use App\Modules\Prestasi\Models\AchievementDocument;
use Illuminate\Http\Request;

/** Pusat Dokumen Mahasiswa: bukti prestasi dan dokumen PKM milik sendiri. */
class DocumentCenterController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $achievementDocs = AchievementDocument::with('achievement')
            ->whereHas('achievement', fn ($q) => $q->visibleTo($user))->latest('id')->limit(30)->get();

        $pkmDocs = PkmDocument::with('submission.team')
            ->whereHas('submission.team', fn ($q) => $q->visibleTo($user))->latest('id')->limit(30)->get();

        return view('documents.index', compact('achievementDocs', 'pkmDocs'));
    }
}
