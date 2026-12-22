<?php

namespace App\Modules\Prestasi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Prestasi\Models\AchievementDocument;
use App\Support\PrivateFileStorage;

class AchievementDocumentController extends Controller
{
    public function download(AchievementDocument $document, PrivateFileStorage $files)
    {
        $this->authorize('view', $document->achievement);

        return $files->download($document->file_path, $document->original_name);
    }
}
