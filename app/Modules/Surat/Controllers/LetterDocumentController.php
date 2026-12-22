<?php

namespace App\Modules\Surat\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Models\LetterDocument;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Services\LetterPdfService;
use App\Support\PrivateFileStorage;
use Illuminate\Support\Facades\Storage;

class LetterDocumentController extends Controller
{
    /** Pratinjau PDF: surat final bila sudah selesai, selain itu draf berwatermark. */
    public function preview(LetterSubmission $submission, LetterPdfService $pdf)
    {
        $this->authorize('preview', $submission);

        $binary = $submission->final_pdf_path && Storage::disk('local')->exists($submission->final_pdf_path)
            ? Storage::disk('local')->get($submission->final_pdf_path)
            : $pdf->render($submission, final: false);

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="surat-'.$submission->registration_number.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function final(LetterSubmission $submission, PrivateFileStorage $files)
    {
        $this->authorize('downloadFinal', $submission);

        return $files->download($submission->final_pdf_path, 'Surat-'.str_replace('/', '-', (string) $submission->letter_number).'.pdf');
    }

    public function download(LetterDocument $document, PrivateFileStorage $files)
    {
        $this->authorize('downloadDocument', $document);

        return $files->download($document->file_path, $document->original_name);
    }
}
