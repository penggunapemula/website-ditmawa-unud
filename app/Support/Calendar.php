<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\Competition;
use App\Models\Scholarship;
use App\Modules\PKM\Models\PkmPeriod;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/** Kalender tenggat diturunkan dari data yang sudah ada, tanpa input ganda. */
class Calendar
{
    /** @return Collection<int,array{uid:string,title:string,type:string,start:Carbon,end:Carbon,url:string,allDay:bool,place:?string}> */
    public static function events(): Collection
    {
        $event = fn (string $uid, string $title, string $type, Carbon $start, Carbon $end, string $url, bool $allDay = true, ?string $place = null) => compact('uid', 'title', 'type', 'start', 'end', 'url', 'allDay', 'place');

        return collect()
            ->concat(Scholarship::published()->get()->map(fn ($s) => $event("beasiswa-{$s->id}", "Tenggat {$s->name}", 'Beasiswa', $s->close_at, $s->close_at, route('scholarships.show', $s->slug))))
            ->concat(Competition::all()->map(fn ($c) => $event("jadwal-{$c->id}", "Tutup pendaftaran {$c->name}", in_array($c->program, ['PKM', 'P2MW', 'Pilmapres'], true) ? $c->program : 'Pendaftaran', $c->close_at, $c->close_at, route('public.services').'#jadwal')))
            ->concat(PkmPeriod::where('is_active', true)->get()->map(fn ($p) => $event("pkm-{$p->id}", "Tutup {$p->name}", 'PKM', $p->close_at, $p->close_at, route('pkm.public.index'), false)))
            ->concat(Agenda::published()->get()->map(fn ($a) => $event("agenda-{$a->id}", $a->title, 'Agenda', $a->start_at, $a->end_at ?? $a->start_at, route('public.agenda', ['bulan' => $a->start_at->format('Y-m')])."#agenda-{$a->id}", false, $a->location)))
            ->sortBy('start')->values();
    }

    public static function ics(Collection $events): string
    {
        $escape = fn (?string $v) => str_replace(['\\', ';', ',', "\r\n", "\n", "\r"], ['\\\\', '\;', '\,', '\n', '\n', ''], (string) $v);
        $lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Ditmawa Unud//ID', 'CALSCALE:GREGORIAN'];
        foreach ($events as $e) {
            $lines = [...$lines, 'BEGIN:VEVENT', "UID:{$e['uid']}@ditmawa", 'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z')];
            $lines[] = $e['allDay'] ? 'DTSTART;VALUE=DATE:'.$e['start']->format('Ymd') : 'DTSTART:'.$e['start']->copy()->utc()->format('Ymd\THis\Z');
            $lines[] = $e['allDay'] ? 'DTEND;VALUE=DATE:'.$e['end']->copy()->addDay()->format('Ymd') : 'DTEND:'.$e['end']->copy()->utc()->format('Ymd\THis\Z');
            $lines = [...$lines, 'SUMMARY:'.$escape($e['title']), 'LOCATION:'.$escape($e['place']), 'URL:'.$e['url'], 'END:VEVENT'];
        }

        return implode("\r\n", [...$lines, 'END:VCALENDAR'])."\r\n";
    }
}
