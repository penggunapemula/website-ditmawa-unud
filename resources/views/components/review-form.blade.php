@props(['action', 'title' => 'Keputusan'])
<form method="POST" action="{{ $action }}" class="rounded-lg border bg-white p-5">
    @csrf
    <h3 class="mb-3 font-semibold">{{ $title }}</h3>
    <x-select label="Keputusan" name="decision" :options="collect(\App\Enums\ReviewDecision::cases())->mapWithKeys(fn ($d) => [$d->value => $d->label()])->all()" />
    <x-field label="Catatan (wajib bila revisi/ditolak)" name="notes" type="textarea" />
    <button class="rounded bg-blue-700 px-4 py-2 text-sm text-white hover:bg-blue-800">Simpan keputusan</button>
</form>
