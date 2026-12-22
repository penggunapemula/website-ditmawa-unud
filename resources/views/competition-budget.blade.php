@php($rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'))
@php($items = $registration->budgetItems()->with('expenses')->get())
<section id="anggaran" class="card card-pad mt-5">
    <h2 class="card-title">Anggaran dan realisasi</h2>
    <p>Rencana {{ $rp($items->sum('planned')) }}, terpakai {{ $rp($items->sum(fn ($i) => $i->expenses->sum('amount'))) }}</p>
    @forelse ($items as $item)
        <div class="mt-5">
            <b>{{ $item->name }}</b>: {{ $rp($item->expenses->sum('amount')) }} dari {{ $rp($item->planned) }}
            <progress max="{{ $item->planned }}" value="{{ $item->expenses->sum('amount') }}" style="width:100%" aria-label="Pemakaian {{ $item->name }}"></progress>
            @foreach ($item->expenses as $e)
                <div class="row">{{ $e->spent_at }}, {{ $rp($e->amount) }}
                    <a class="link" href="{{ route('competitions.expenses.receipt', $e) }}">Bukti</a>
                    <span class="badge">{{ $e->verified_at ? 'Terverifikasi' : 'Menunggu verifikasi' }}</span>
                    @if (! $e->verified_at && auth()->user()->role->value === 'admin')
                        <form method="post" action="{{ route('competitions.expenses.verify', $e) }}">@csrf<button class="btn btn-secondary btn-sm">Verifikasi</button></form>
                    @endif
                </div>
            @endforeach
            @if ($registration->user_id === auth()->id() && in_array($registration->status, ['IMPLEMENTATION', 'ACHIEVEMENT_PENDING', 'ACHIEVEMENT_VERIFIED']))
                <form class="row" method="post" enctype="multipart/form-data" action="{{ route('competitions.expenses.add', [$registration, $item]) }}">@csrf
                    <input class="input" type="number" name="amount" min="1" placeholder="Jumlah (Rp)" required>
                    <input class="input" type="date" name="spent_at" required aria-label="Tanggal belanja">
                    <input class="input" type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png" required aria-label="Bukti belanja">
                    <button class="btn btn-secondary">Catat belanja</button>
                </form>
            @endif
        </div>
    @empty
        <p class="muted">Belum ada pos anggaran.</p>
    @endforelse
    @if ($editable)
        <form class="row mt-5" method="post" action="{{ route('competitions.budget.add', $registration) }}">@csrf
            <input class="input" name="name" placeholder="Nama pos anggaran" required>
            <input class="input" type="number" name="planned" min="1" placeholder="Rencana (Rp)" required>
            <button class="btn btn-primary">Tambah pos</button>
        </form>
    @endif
    @foreach (['name', 'planned', 'amount', 'spent_at', 'receipt'] as $f) @error($f)<span class="field-error">{{ $message }}</span>@enderror @endforeach
</section>
