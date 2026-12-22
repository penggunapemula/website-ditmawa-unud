<?php

namespace App\Support;

/** Pembuat PDF teks sederhana (A4, Helvetica) tanpa dependensi. */
class SimplePdf
{
    public static function table(string $title, array $rows): string
    {
        $esc = fn ($s) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], mb_convert_encoding($s, 'Windows-1252', 'UTF-8'));
        $text = fn ($x, $y, $size, $s, $font = 1) => "BT /F$font $size Tf $x $y Td (".$esc($s).") Tj ET\n";
        $pages = [];
        foreach (array_chunk($rows, 14) as $chunk) {
            $c = $text(40, 800, 15, $title, 2).$text(40, 782, 9, 'Direktorat Kemahasiswaan Universitas Udayana, dicetak '.date('d-m-Y'));
            $y = 750;
            foreach ($chunk as $r) {
                $c .= $text(40, $y, 11, $r['code'].'  '.$r['name'], 2).$text(40, $y - 14, 9, $r['description'].' (Peserta: '.$r['participant'].')')."0.8 G 40 ".($y - 24)." m 555 ".($y - 24)." l S\n";
                $y -= 48;
            }
            $pages[] = $c;
        }
        $obj = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 2 => '', 3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>', 4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>'];
        $kids = [];
        foreach ($pages ?: [$text(40, 800, 12, 'Tidak ada data.')] as $c) {
            $n = count($obj) + 1;
            $obj[$n] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ".($n + 1)." 0 R >>";
            $obj[$n + 1] = '<< /Length '.strlen($c)." >>\nstream\n$c\nendstream";
            $kids[] = "$n 0 R";
        }
        $obj[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        $out = "%PDF-1.4\n";
        $off = [];
        foreach ($obj as $i => $body) {
            $off[] = strlen($out);
            $out .= "$i 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($out);
        $out .= 'xref'."\n0 ".(count($obj) + 1)."\n0000000000 65535 f \n";
        foreach ($off as $o) {
            $out .= sprintf("%010d 00000 n \n", $o);
        }

        return $out.'trailer << /Size '.(count($obj) + 1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    }
}
