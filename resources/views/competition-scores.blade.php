@php($done = $x->reviews->whereNotNull('submitted_at'))
@if ($admin)
    @foreach ($x->reviews as $rv)<div class="muted">{{ $rv->reviewer->name }}: {{ $rv->total ?? 'belum menilai' }}</div>@endforeach
    @if (in_array($x->status, ['ADMIN_APPROVED', 'UNDER_REVIEW']))
        <form method="POST" action="{{ route('competitions.reviews.assign', $x) }}" class="row">@csrf
            <select class="select" name="reviewer_id" required aria-label="Reviewer"><option value="">Pilih reviewer</option>@foreach (\App\Models\User::where('role', 'dosen')->orderBy('name')->get() as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select>
            <button class="btn btn-secondary">Tugaskan</button>
        </form>
    @endif
@elseif ($done->isNotEmpty() && ! in_array($x->status, ['UNDER_REVIEW', 'ADMIN_APPROVED']))
    <p><b>Nilai rata-rata: {{ round($done->avg('total')) }}</b></p>
    @foreach ($done as $rv)<p class="muted">Catatan reviewer: {{ $rv->notes }}</p>@endforeach
@endif
