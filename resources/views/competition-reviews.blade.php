@extends('layouts.app')
@section('title', 'Review Kompetisi')
@section('content')
<section class="unud-hero"><h1>Review Kompetisi</h1><p>{{ $reviews->whereNull('submitted_at')->count() }} penilaian menunggu Anda.</p></section>
<div class="stack">
@forelse ($reviews as $rv)
    <article class="card card-pad">
        <strong>{{ $rv->registration->title }}</strong>
        <div class="muted">{{ $rv->registration->competition->name }}. <a class="link" href="{{ route('competitions.file', $rv->registration) }}">Unduh proposal</a></div>
        @if ($rv->submitted_at)
            <p>Nilai akhir {{ $rv->total }}. Penilaian terkunci.</p>
        @elseif ($rv->registration->status !== 'UNDER_REVIEW')
            <p>Menunggu admin membuka tahap review.</p>
        @else
            <form method="POST" action="{{ route('competitions.reviews.submit', $rv) }}" class="stack">@csrf
                @foreach (\App\Models\CompetitionReview::rubricFor($rv->registration->competition->name) as $k => $w)<label>{{ $k }} (bobot {{ $w }}%)<input class="input" type="number" min="0" max="100" name="scores[{{ $k }}]" value="{{ old("scores.$k") }}" required></label>@endforeach
                <label>Catatan<textarea class="textarea" name="notes" required>{{ old('notes') }}</textarea></label>
                <label><input type="checkbox" name="no_conflict" value="1" required> Saya tidak memiliki konflik kepentingan.</label>
                <button class="btn btn-primary">Kirim dan kunci nilai</button>
            </form>
        @endif
    </article>
@empty
    <p class="card card-pad">Belum ada penugasan dari admin.</p>
@endforelse
</div>
@endsection
