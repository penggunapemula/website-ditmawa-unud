<?php

namespace App\Modules\PKM\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\PKM\Models\PkmDocument;
use App\Support\PrivateFileStorage;

class PkmDocumentController extends Controller
{
    public function download(PkmDocument $document, PrivateFileStorage $files)
    {
        $this->authorize('view', $document->submission);

        return $files->download($document->file_path, $document->original_name);
    }
}
