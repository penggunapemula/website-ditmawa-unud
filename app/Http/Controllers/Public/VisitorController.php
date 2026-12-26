<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Faq;
use App\Models\PageFeedback;
use App\Support\Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
    public function contact()
    {
        return view('public.contact', ['faqs' => Faq::where('is_active', true)->orderBy('sort_order')->take(4)->get()]);
    }

    public function create()
    {
        return view('public.aspirations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|in:'.implode(',', Aspiration::CATEGORIES),
            'body' => 'required|string|min:10|max:5000',
            'name' => 'nullable|string|max:100',
            'contact' => 'nullable|string|max:150',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'website' => 'nullable|prohibited', // jebakan bot
        ], [], ['body' => 'isi', 'category' => 'kategori', 'attachment' => 'lampiran']);
        unset($data['website']);
        $secret = Str::upper(Str::random(8));
        $data['ticket'] = 'ASP-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        $data['secret_hash'] = Hash::make($secret);
        $data['status'] = 'Baru';
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('aspirasi', 'local');
        }
        Aspiration::create($data);

        return redirect()->route('aspirations.create')->with('ticket', ['ticket' => $data['ticket'], 'secret' => $secret]);
    }

    public function track()
    {
        return view('public.aspirations.track', ['item' => null]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['ticket' => 'required|string|max:20', 'secret' => 'required|string|max:20']);
        $item = Aspiration::where('ticket', Str::upper(trim($data['ticket'])))->first();
        if (! $item || ! Hash::check(Str::upper(trim($data['secret'])), $item->secret_hash)) {
            return back()->withInput($request->only('ticket'))->withErrors(['ticket' => 'Nomor tiket atau kode rahasia tidak cocok.']);
        }

        return view('public.aspirations.track', ['item' => $item]);
    }

    public function feedback(Request $request)
    {
        $data = $request->validate(['path' => 'required|string|max:200|starts_with:/', 'helpful' => 'required|boolean']);
        PageFeedback::create($data);

        return response()->json(['ok' => true]);
    }

    public function saved()
    {
        return view('public.saved', [
            'events' => Calendar::events()->mapWithKeys(fn ($e) => [$e['uid'] => ['title' => $e['title'], 'date' => $e['start']->toDateString(), 'url' => $e['url']]]),
        ]);
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function offline()
    {
        return view('public.offline');
    }
}
