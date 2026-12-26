<?php

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportPdf
{
    public static function render(array $data): string
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $pdf = new Dompdf($options);
        $logo = public_path('images/unud-logo.png');
        $data['logo'] = is_file($logo) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logo)) : null;
        $pdf->loadHtml(view('pdf.report', $data)->render(), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();
        $font = $pdf->getFontMetrics()->getFont('DejaVu Sans');
        $pdf->getCanvas()->page_text(470, 810, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 8, [0.25, 0.32, 0.42]);

        return $pdf->output();
    }
}
