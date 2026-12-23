<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\CompetitionRegistration;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\Prestasi\Models\Achievement;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class InsightsController extends Controller
{
    private const CATEGORIES = [
        'all' => 'Semua program',
        'prestasi' => 'Prestasi mahasiswa',
        'pkm' => 'PKM',
        'p2mw' => 'P2MW',
        'pilmapres' => 'Pilmapres',
    ];

    public function index(Request $request)
    {
        return view('operator.reports.index', $this->reportData($request));
    }

    public function export(Request $request)
    {
        $data = $this->reportData($request);
        $html = view('operator.reports.pdf', $data)->render();
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return response()->streamDownload(
            fn () => print $pdf->output(),
            'laporan-kemahasiswaan-'.$data['period'].'-bulan.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    private function reportData(Request $request): array
    {
        $filters = $request->validate([
            'period' => ['nullable', 'in:1,6,12'],
            'category' => ['nullable', 'in:all,prestasi,pkm,p2mw,pilmapres'],
        ]);
        $period = (int) ($filters['period'] ?? 6);
        $category = $filters['category'] ?? 'all';
        $end = now();
        $start = $period === 1
            ? $end->copy()->subMonth()
            : $end->copy()->subMonths($period - 1)->startOfMonth();

        $queries = [
            'prestasi' => fn () => Achievement::query()->whereBetween('created_at', [$start, $end]),
            'pkm' => fn () => PkmSubmission::query()->whereBetween('created_at', [$start, $end]),
            'p2mw' => fn () => CompetitionRegistration::query()
                ->whereBetween('competition_registrations.created_at', [$start, $end])
                ->whereHas('competition', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', ['%p2mw%'])),
            'pilmapres' => fn () => CompetitionRegistration::query()
                ->whereBetween('competition_registrations.created_at', [$start, $end])
                ->whereHas('competition', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', ['%pilmapres%'])),
        ];

        $metrics = [
            'prestasi' => [
                'label' => 'Prestasi mahasiswa',
                'total' => $queries['prestasi']()->count(),
                'detail' => $queries['prestasi']()->where('status', 'approved')->count().' terverifikasi',
            ],
            'pkm' => [
                'label' => 'Pengajuan PKM',
                'total' => $queries['pkm']()->count(),
                'detail' => 'proposal tercatat',
            ],
            'p2mw' => [
                'label' => 'Pendaftaran P2MW',
                'total' => $queries['p2mw']()->count(),
                'detail' => $queries['p2mw']()->where('status', 'ACHIEVEMENT_VERIFIED')->count().' capaian tervalidasi',
            ],
            'pilmapres' => [
                'label' => 'Pendaftaran Pilmapres',
                'total' => $queries['pilmapres']()->count(),
                'detail' => $queries['pilmapres']()->where('status', 'ACHIEVEMENT_VERIFIED')->count().' capaian tervalidasi',
            ],
        ];

        $selectedCategories = $category === 'all' ? array_keys($queries) : [$category];
        $dates = collect($selectedCategories)
            ->flatMap(fn ($key) => $queries[$key]()->pluck('created_at'))
            ->map(fn ($date) => Carbon::parse($date));
        $daily = $period === 1;
        $bucketStart = $daily ? $start->copy()->startOfDay() : $start->copy()->startOfMonth();
        $bucketEnd = $end->copy()->startOfDay();
        $bucketFormat = $daily ? 'Y-m-d' : 'Y-m';
        $dateCounts = $dates->countBy(fn (Carbon $date) => $date->format($bucketFormat));
        $timeline = [];

        for ($date = $bucketStart->copy(); $date <= $bucketEnd; $date = $daily ? $date->addDay() : $date->addMonth()) {
            $timeline[] = [
                'label' => $date->translatedFormat($daily ? 'd M' : 'M Y'),
                'count' => (int) $dateCounts->get($date->format($bucketFormat), 0),
            ];
        }

        return [
            'period' => $period,
            'category' => $category,
            'categories' => self::CATEGORIES,
            'categoryLabel' => self::CATEGORIES[$category],
            'metrics' => collect($metrics)->only($selectedCategories),
            'timeline' => $timeline,
            'maxCount' => max(1, ...array_column($timeline, 'count')),
            'start' => $start,
            'end' => $end,
        ];
    }
}
