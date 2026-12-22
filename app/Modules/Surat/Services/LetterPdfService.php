<?php

namespace App\Modules\Surat\Services;

use App\Modules\Surat\Models\LetterSubmission;
use App\Support\Qr\QrImage;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Membuat PDF surat dengan Dompdf dari view Blade `modules.surat.pdf.letter`.
 * Mode "draft" = pratinjau berwatermark tanpa QR; mode "final" = lengkap dengan blok persetujuan elektronik.
 */
class LetterPdfService
{
    public function __construct(private QrImage $qr) {}

    public function render(LetterSubmission $submission, bool $final): string
    {
        $submission->loadMissing(['letterType', 'faculty', 'studyProgram', 'signatures.verificationToken']);

        $signatures = $submission->signatures
            ->where('revision_no', $submission->revision_no)
            ->whereNull('revoked_at')->values()
            ->map(function ($signature) {
                $token = $signature->verificationToken?->token;
                $signature->qr_uri = $token ? $this->qr->dataUri(route('surat.verify', $token)) : null;

                return $signature;
            });

        $tz = config('surat.timezone');
        $dateSource = $signatures->max('signed_at') ?? now();

        $html = view('modules.surat.pdf.letter', [
            'submission' => $submission,
            'final' => $final,
            'signatures' => $final ? $signatures : collect(),
            'head' => config('surat.letterhead'),
            'dateText' => config('surat.letterhead.place').', '.$dateSource->copy()->timezone($tz)->locale('id')->translatedFormat('j F Y'),
            'tz' => $tz,
            'tzLabel' => config('surat.timezone_label'),
            'bodyLines' => $this->parseBody((string) $submission->rendered_body),
        ])->render();

        return $this->toPdf($html, $final);
    }

    /** @return array<int,array{type:string,label?:string,text:string}> */
    private function parseBody(string $body): array
    {
        $lines = [];
        foreach (preg_split('/\R/', $body) as $line) {
            if (str_starts_with($line, '>')) {
                [$label, $value] = array_pad(explode('|', ltrim(substr($line, 1)), 2), 2, '');
                $lines[] = ['type' => 'row', 'label' => trim($label), 'text' => trim($value)];
            } elseif (trim($line) === '') {
                $lines[] = ['type' => 'gap', 'text' => ''];
            } else {
                $lines[] = ['type' => 'p', 'text' => $line];
            }
        }

        return $lines;
    }

    private function toPdf(string $html, bool $final): string
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);   // tidak mengambil resource dari luar
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Helvetica');
        $options->set('chroot', [base_path('resources/views')]);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $metrics = $dompdf->getFontMetrics();
        $font = $metrics->getFont('Helvetica');
        $bold = $metrics->getFont('Helvetica', 'bold');

        $canvas->page_text(500, 818, 'Hal. {PAGE_NUM} dari {PAGE_COUNT}', $font, 7.5, [0.4, 0.4, 0.4]);
        if (! $final) {
            $canvas->page_text(95, 560, 'PRATINJAU - BELUM DITANDATANGANI', $bold, 30, [0.9, 0.9, 0.92], 0, 0, 38);
        }

        return $dompdf->output();
    }
}
