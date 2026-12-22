@extends('layouts.app')
@section('title', 'Jadwal Bimbingan')
@section('page', 'guidance')
@push('head') @vite(['resources/css/pages/guidance.css', 'resources/css/pages/dashboard.css']) @endpush
@section('content')
@php($me = auth()->user())
<x-page-header :title="$me->isDosen() ? 'Jadwal & Logbook Bimbingan' : 'Jadwal Bimbingan Saya'" :desc="$me->isDosen() ? 'Tanggapi permintaan bimbingan mahasiswa dan catat hasilnya.' : 'Ajukan jadwal bimbingan kepada dosen pembimbing dan lihat logbook hasil bimbingan.'">
    @if ($me->isMahasiswa())<a href="{{ route('guidance.create') }}" class="btn btn-primary"><x-icon name="plus" /> Ajukan bimbingan</a>
        <a href="{{ route('chat.index') }}" class="btn btn-secondary"><x-icon name="chat" /> Chat dosen</a>@endif
</x-page-header>

<nav class="tabs">@foreach ($tabs as $key => $label)<a href="{{ route('guidance.index', ['tab' => $key]) }}" @class(['tab', 'is-active' => $tab === $key])>{{ $label }} <span class="tab-count">{{ $counts[$key] }}</span></a>@endforeach</nav>

<div class="g-list">
@forelse ($sessions as $s)
    @php($when = $s->when()->copy()->timezone(config('surat.timezone'))->locale('id'))
    <article class="g-card is-{{ $s->status->value }}">
        <div class="g-date"><b>{{ $when->format('d') }}</b><span>{{ $when->translatedFormat('M Y') }}</span></div>
        <div>
            <div class="row" style="justify-content:space-between;align-items:flex-start"><h3>{{ $s->topic }}</h3><x-status-badge :status="$s->status" /></div>
            <div class="g-meta">
                <span><x-icon name="clock" /> {{ $when->format('H:i') }} {{ config('surat.timezone_label') }}</span>
                <span><x-icon name="{{ $s->mode === 'online' ? 'eye' : 'home' }}" /> {{ $s->mode === 'online' ? 'Daring' : 'Tatap muka' }}@if ($s->location) · {{ $s->location }}@endif</span>
                <span><x-icon name="user" /> {{ $me->isDosen() ? $s->student->name.' ('.$s->student->studentProfile?->nim.')' : $s->lecturer->name }}</span>
                @if ($s->team)<span><x-icon name="flask" /> {{ $s->team->name }}</span>@endif
            </div>
            @if ($s->agenda)<div class="g-body">{{ $s->agenda }}</div>@endif
            @if ($s->status->value === 'requested' && $s->scheduled_at === null)<div class="g-meta" style="margin-top:.5rem"><span>Usulan: {{ $s->proposed_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('l, j F Y H:i') }}</span></div>@endif
            @if ($s->lecturer_note && in_array($s->status->value, ['rejected', 'scheduled', 'cancelled']))<div class="g-note"><strong>Catatan dosen:</strong> {{ $s->lecturer_note }}</div>@endif
            @if ($s->status->value === 'completed')
                <div class="g-result"><b>Hasil bimbingan</b>{{ $s->result_notes }}@if ($s->next_steps)<br><br><b>Tindak lanjut</b>{{ $s->next_steps }}@endif</div>
            @endif

            <div class="g-actions">
                @if ($me->isDosen() && $s->status->value === 'requested')
                    <button class="btn btn-success btn-sm" data-modal-open="accept-{{ $s->id }}"><x-icon name="check-circle" /> Terima</button>
                    <button class="btn btn-secondary btn-sm" data-modal-open="reject-{{ $s->id }}"><x-icon name="x" /> Tolak</button>
                @endif
                @if ($me->isDosen() && $s->status->value === 'scheduled')
                    <button class="btn btn-primary btn-sm" data-modal-open="done-{{ $s->id }}"><x-icon name="badge-check" /> Catat hasil</button>
                @endif
                @can('cancel', $s)<x-confirm-form :action="route('guidance.cancel', $s)" message="Batalkan sesi bimbingan ini?" label="Batalkan" class="btn btn-ghost btn-sm" />@endcan
            </div>
        </div>
    </article>

    @if ($me->isDosen())
        @if ($s->status->value === 'requested')
            <x-modal :id="'accept-'.$s->id" title="Terima permintaan bimbingan">
                <form method="POST" action="{{ route('guidance.accept', $s) }}">@csrf
                    <div class="modal-body"><p class="muted" style="font-size:.84rem;margin:0 0 1rem">Usulan: {{ $s->proposed_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('l, j F Y H:i') }}. Kosongkan bila menyetujui waktu usulan.</p>
                        <div class="field"><label class="field-label">Jadwal pengganti (opsional)</label><input class="input" type="datetime-local" name="scheduled_at"></div>
                        <div class="field"><label class="field-label">Lokasi / tautan pertemuan</label><input class="input" name="location" value="{{ $s->location }}"></div>
                        <div class="field" style="margin:0"><label class="field-label">Catatan untuk mahasiswa</label><textarea class="textarea" name="note" rows="2"></textarea></div></div>
                    <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn btn-success">Terima & jadwalkan</button></div>
                </form></x-modal>
            <x-modal :id="'reject-'.$s->id" title="Tolak permintaan bimbingan">
                <form method="POST" action="{{ route('guidance.reject', $s) }}">@csrf
                    <div class="modal-body"><div class="field" style="margin:0"><label class="field-label">Alasan / saran waktu lain<span class="req">*</span></label><textarea class="textarea" name="note" required minlength="5" maxlength="1000"></textarea></div></div>
                    <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn btn-danger">Tolak</button></div>
                </form></x-modal>
        @elseif ($s->status->value === 'scheduled')
            <x-modal :id="'done-'.$s->id" title="Catat hasil bimbingan" size="38rem">
                <form method="POST" action="{{ route('guidance.complete', $s) }}">@csrf
                    <div class="modal-body"><div class="field"><label class="field-label">Hasil bimbingan<span class="req">*</span></label><textarea class="textarea" name="result_notes" required minlength="10" rows="4"></textarea></div>
                        <div class="field" style="margin:0"><label class="field-label">Tindak lanjut untuk mahasiswa</label><textarea class="textarea" name="next_steps" rows="3"></textarea></div></div>
                    <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn btn-primary">Simpan ke logbook</button></div>
                </form></x-modal>
        @endif
    @endif
@empty
    <div class="card"><x-empty-state icon="calendar" title="Belum ada sesi bimbingan" :text="$me->isMahasiswa() ? 'Ajukan jadwal kepada dosen pembimbing Anda.' : 'Permintaan bimbingan mahasiswa akan muncul di sini.'">
        @if ($me->isMahasiswa())<a class="btn btn-primary btn-sm" href="{{ route('guidance.create') }}">Ajukan bimbingan</a>@endif</x-empty-state></div>
@endforelse
</div>
<x-pagination :paginator="$sessions" />
@endsection
