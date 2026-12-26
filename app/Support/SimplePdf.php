<?php

namespace App\Support;

use Dompdf\Dompdf;

class SimplePdf
{
    public static function table(string $title, array $rows): string
    {
        $pdf = new Dompdf;
        $pdf->loadHtml(view('pdf.table', compact('title', 'rows'))->render(), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();

        return $pdf->output();
    }
}
