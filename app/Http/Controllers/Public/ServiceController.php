<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\ExternalLink;
use App\Models\Flow;
use App\Models\Guide;
use App\Models\Organization;
use App\Models\Scholarship;
use App\Models\Service;
use App\Support\SimplePdf;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('public.services', [
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'programs' => config('programs'),
            'schedule' => Competition::whereDate('close_at', '>=', today())->orderBy('close_at')->get(),
        ]);
    }

    public function export(Request $request, string $format)
    {
        $category = strtoupper((string) $request->query('kategori'));
        $category = array_key_exists($category, config('programs')) ? $category : '';
        $term = mb_strtolower(trim((string) $request->query('q')));
        $rows = collect(config('programs'))
            ->when($category !== '', fn ($c) => $c->only($category))
            ->flatMap(fn ($group, $key) => collect($group['items'])->map(fn ($item) => ['category' => $key] + $item))
            ->filter(fn ($r) => $term === '' || str_contains(mb_strtolower(implode(' ', $r)), $term))
            ->values()->all();
        $name = 'daftar-program-'.strtolower($category ?: 'semua');

        if ($format === 'pdf') {
            return response(SimplePdf::table('Daftar Program '.($category ?: 'Kemahasiswaan'), $rows), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => "attachment; filename=\"$name.pdf\""]);
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kategori', 'Kode', 'Nama', 'Deskripsi', 'Peserta'], ',', '"', '');
            foreach ($rows as $r) {
                fputcsv($out, array_values($r), ',', '"', '');
            }
            fclose($out);
        }, "$name.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function scholarships(Request $request)
    {
        $items = Scholarship::published()->get()
            ->when($request->query('q'), fn ($c, $t) => $c->filter(fn ($s) => str_contains(mb_strtolower("{$s->name} {$s->provider}"), mb_strtolower($t))))
            ->when($request->query('jenis'), fn ($c, $v) => $c->where('type', $v))
            ->when($request->query('status'), fn ($c, $v) => $c->filter(fn ($s) => $s->state() === $v))
            // Yang masih bisa didaftari tampil dulu, diurutkan dari tenggat terdekat.
            ->sortBy(fn ($s) => [$s->state() === 'ditutup' ? 1 : 0, $s->close_at->timestamp]);

        return view('public.scholarships.index', ['items' => $items->values()]);
    }

    public function scholarship(string $slug)
    {
        return view('public.scholarships.show', ['item' => Scholarship::published()->where('slug', $slug)->firstOrFail()]);
    }

    public function organizations(Request $request)
    {
        return view('public.organizations.index', [
            'items' => Organization::where('is_active', true)
                ->when($request->query('q'), fn ($q, $t) => $q->where('name', 'like', "%{$t}%"))
                ->when($request->query('fakultas'), fn ($q, $v) => $q->where('faculty', $v))
                ->when($request->query('minat'), fn ($q, $v) => $q->where('interest', $v))
                ->orderBy('name')->paginate(18)->withQueryString(),
        ]);
    }

    public function organization(string $slug)
    {
        return view('public.organizations.show', ['item' => Organization::where('is_active', true)->where('slug', $slug)->firstOrFail()]);
    }

    public function systems()
    {
        $order = array_flip(config('ditmawa.link_categories'));

        return view('public.systems', ['groups' => ExternalLink::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category')->sortBy(fn ($v, $k) => $order[$k] ?? 99)]);
    }

    public function flow(Request $request)
    {
        $flows = Flow::where('is_published', true)->orderBy('sort_order')->get()->unique('program');

        return view('public.flow', ['flows' => $flows->values(), 'active' => $request->query('program')]);
    }

    public function finder()
    {
        return view('public.finder', [
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'scholarships' => Scholarship::published()->where('close_at', '>=', today())->orderBy('close_at')->get(),
            'links' => ExternalLink::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function checklist()
    {
        return view('public.checklist', [
            'scholarships' => Scholarship::published()->where('close_at', '>=', today())->get(),
            'services' => Service::where('is_active', true)->whereNotNull('requirements')->get(),
        ]);
    }

    public function counseling()
    {
        return view('public.counseling');
    }

    public function guide()
    {
        return view('public.guide', ['items' => Guide::where('is_active', true)->orderBy('sort_order')->get()]);
    }
}
