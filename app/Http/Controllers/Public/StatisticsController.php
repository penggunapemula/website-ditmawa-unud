<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\ReportPdf;
use App\Support\Stats;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function data(Request $request): array
    {
        $filters = $request->validate([
            'tahun' => 'nullable|integer|between:2000,2100',
            'fakultas' => 'nullable|in:'.implode(',', config('ditmawa.faculties')),
            'jenis' => 'nullable|in:'.implode(',', array_keys(Stats::METRICS)),
        ]);
        $year = isset($filters['tahun']) ? (int) $filters['tahun'] : null;
        $faculty = $filters['fakultas'] ?? null;
        $only = $filters['jenis'] ?? null;

        return [
            'metrics' => Stats::build($year, $faculty, $only),
            'year' => $year, 'faculty' => $faculty, 'only' => $only,
            'years' => Stats::years(),
            'period' => $year ? "Tahun {$year}" : 'Semua tahun',
            'query' => array_filter($filters),
        ];
    }

    public function index(Request $request)
    {
        return view('public.statistics', $this->data($request));
    }

    public function preview(Request $request)
    {
        return view('pdf.preview', $this->data($request));
    }

    public function pdf(Request $request)
    {
        return response(ReportPdf::render($this->data($request)), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="rekap-kemahasiswaan.pdf"']);
    }

    public function csv(Request $request)
    {
        $data = $this->data($request);

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Jenis', 'Tahun', 'Fakultas', 'Kelompok', 'Jumlah', 'Sumber'], ',', '"', '');
            foreach ($data['metrics'] as $metric) {
                foreach ($metric['rows'] as $row) {
                    fputcsv($out, [$metric['label'], $row['year'], $row['faculty'], $row['group'], $row['value'], $metric['sample'] ? 'Data contoh' : 'Database'], ',', '"', '');
                }
            }
            fclose($out);
        }, 'rekap-kemahasiswaan.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
