<?php

namespace App\Support;

use App\Models\CompetitionRegistration;
use App\Models\Organization;
use App\Models\SampleStat;
use App\Models\Scholarship;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Support\Collection;

/**
 * Rekap agregat (tanpa identitas). Tiap metrik memakai data database bila ada;
 * bila kosong memakai data contoh dari seeder dan diberi label.
 */
class Stats
{
    public const METRICS = ['prestasi' => 'Prestasi mahasiswa', 'beasiswa' => 'Penerima beasiswa', 'pkm' => 'Proposal PKM', 'p2mw' => 'Peserta P2MW', 'pilmapres' => 'Peserta Pilmapres', 'ormawa' => 'Organisasi mahasiswa'];

    /** @return array<string,array{label:string,rows:Collection,total:int,sample:bool}> */
    public static function build(?int $year = null, ?string $faculty = null, ?string $only = null): array
    {
        $result = [];
        foreach (self::METRICS as $metric => $label) {
            if ($only && $only !== $metric) {
                continue;
            }
            $rows = self::real($metric);
            $sample = $rows->isEmpty();
            if ($sample) {
                $rows = SampleStat::where('metric', $metric)->get()->map(fn ($s) => ['year' => $s->year, 'faculty' => $s->faculty, 'group' => $s->label, 'value' => $s->value]);
            }
            $rows = $rows->when($year, fn ($c) => $c->where('year', $year))->when($faculty, fn ($c) => $c->where('faculty', $faculty))->values();
            $result[$metric] = ['label' => $label, 'rows' => $rows, 'total' => (int) $rows->sum('value'), 'sample' => $sample];
        }

        return $result;
    }

    private static function real(string $metric): Collection
    {
        $row = fn ($year, $faculty = null, $group = null, $value = 1) => ['year' => (int) $year, 'faculty' => $faculty, 'group' => $group, 'value' => (int) $value];

        return match ($metric) {
            'prestasi' => Achievement::published()->with('level')->get()->map(fn ($a) => $row($a->event_date->year, $a->faculty, $a->level?->name))->toBase(),
            'beasiswa' => Scholarship::published()->whereNotNull('recipients')->get()->map(fn ($s) => $row($s->close_at->year, null, $s->type, $s->recipients))->toBase(),
            'pkm' => PkmSubmission::with('team.scheme')->get()->map(fn ($p) => $row($p->created_at->year, $p->team?->faculty, $p->team?->scheme?->code))->toBase(),
            'p2mw', 'pilmapres' => CompetitionRegistration::with('competition')->get()
                ->filter(fn ($r) => str_contains(strtolower($r->competition?->name.' '.$r->competition?->program), $metric))
                ->map(fn ($r) => $row($r->created_at->year))->values()->toBase(),
            'ormawa' => Organization::where('is_active', true)->get()->map(fn ($o) => $row(now()->year, $o->faculty, $o->type))->toBase(),
        };
    }

    public static function sum(Collection $rows, string $key): Collection
    {
        return $rows->filter(fn ($r) => filled($r[$key]))->groupBy($key)->map(fn ($g) => (int) $g->sum('value'))->sortKeys();
    }

    public static function years(): array
    {
        $years = collect(self::build())->flatMap(fn ($m) => $m['rows']->pluck('year'))->unique()->sortDesc()->values()->all();

        return $years ?: [now()->year];
    }
}
