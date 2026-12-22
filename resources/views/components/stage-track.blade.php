@props(['status', 'type' => 'pkm'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $steps = $type === 'pkm' ? ['Draf', 'Dosen pembimbing', 'Administrasi', 'Seleksi internal', 'Pengiriman', 'Pendanaan'] : ['Draf', 'Dosen pembimbing', 'Administrasi', 'Disetujui'];
    $now = match ($value) {
        'draft' => 0, 'waiting_lecturer', 'revision_lecturer', 'rejected_lecturer' => 1, 'waiting_admin', 'revision_admin', 'rejected_admin' => 2,
        'internal_selection', 'failed_internal' => 3, 'approved' => 3, 'ready_to_submit', 'waiting_external' => 4, default => 5,
    };
    $state = str_starts_with($value, 'revision') ? 'warn' : (in_array($value, ['rejected_lecturer', 'rejected_admin', 'failed_internal', 'not_funded']) ? 'bad' : '');
@endphp
<ol class="stage" aria-label="Tahapan pengajuan">
    @foreach ($steps as $i => $label)
        <li class="{{ $i < $now || in_array($value, ['approved', 'funded']) ? 'is-done' : ($i === $now ? 'is-now '.$state : '') }}" @if ($i === $now) aria-current="step" @endif><i>{{ $i + 1 }}</i>{{ $label }}@if ($i === $now && $state)<small>{{ $state === 'warn' ? 'Perlu revisi' : 'Tidak lolos' }}</small>@endif</li>
    @endforeach
</ol>
