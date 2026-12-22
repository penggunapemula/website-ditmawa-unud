<?php

namespace App\Support\Qr;

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

/** Pembuat QR Code (endroid/qr-code) dalam bentuk data URI agar bisa ditanam di HTML/PDF. */
class QrImage
{
    public function dataUri(string $text, int $size = 240): string
    {
        $qr = new QrCode(
            data: $text,
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 6,
        );

        return (new PngWriter)->write($qr)->getDataUri();
    }
}
