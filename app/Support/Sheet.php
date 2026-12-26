<?php

namespace App\Support;

use ZipArchive;

/** Pembaca CSV dan XLSX sederhana untuk impor (lembar pertama saja). */
class Sheet
{
    public static function read(string $path, string $extension): array
    {
        return $extension === 'xlsx' ? self::xlsx($path) : self::csv($path);
    }

    private static function csv(string $path): array
    {
        $text = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($path));
        $first = strtok($text, "\n") ?: '';
        $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $text);
        rewind($handle);
        $rows = [];
        while (($row = fgetcsv($handle, null, $delimiter, '"', '')) !== false) {
            $rows[] = $row;
        }

        return $rows;
    }

    private static function xlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return [];
        }
        $sheet = $zip->statName('xl/worksheets/sheet1.xml');
        // Batas ukuran setelah diekstrak untuk menolak berkas bom zip.
        if (! $sheet || $sheet['size'] > 8_000_000) {
            return [];
        }
        $strings = [];
        if ($xml = $zip->getFromName('xl/sharedStrings.xml')) {
            foreach (simplexml_load_string($xml)->si as $item) {
                $strings[] = trim(strip_tags($item->asXML()));
            }
            $strings = array_map(fn ($s) => html_entity_decode($s, ENT_QUOTES | ENT_XML1), $strings);
        }
        $rows = [];
        foreach (simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'))->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $cell) {
                preg_match('/^[A-Z]+/', (string) $cell['r'], $m);
                $col = 0;
                foreach (str_split($m[0] ?? 'A') as $letter) {
                    $col = $col * 26 + ord($letter) - 64;
                }
                $value = match ((string) $cell['t']) {
                    's' => $strings[(int) $cell->v] ?? '',
                    'inlineStr' => (string) $cell->is->t,
                    default => (string) $cell->v,
                };
                $cells[$col - 1] = $value;
            }
            $last = $cells ? max(array_keys($cells)) : -1;
            $rows[] = $last < 0 ? [] : array_map(fn ($i) => $cells[$i] ?? '', range(0, $last));
        }

        return $rows;
    }
}
