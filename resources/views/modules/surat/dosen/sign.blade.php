@extends('layouts.app')
@section('title', 'Tanda Tangan Surat')
@section('page', 'surat-sign')
@push('head') @vite(['resources/css/pages/surat-detail.css', 'resources/css/pages/dosen.css', 'resources/js/pages/sign.js']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Persetujuan Surat' => route('surat.dosen.index'), $submission->registration_number => route('surat.dosen.show', $submission), 'Tanda tangan' => null]" />@endsection
@section('content')
<x-page-header :title="$submission->letterType->name" :desc="'Periksa isi surat dengan saksama sebelum menandatangani — '.$submission->student->name.' ('.$submission->student->studentProfile?->nim.')'" />
<div class="sign-layout">
    <section class="card sign-preview">
        <div class="card-head"><div><div class="card-title">Pratinjau surat</div><div class="card-sub">{{ $submission->letter_number }}</div></div><a class="btn btn-secondary btn-sm" href="{{ route('surat.pdf', $submission) }}" target="_blank" rel="noopener"><x-icon name="eye" /> Buka penuh</a></div>
        @include('modules.surat.partials.document-preview')
    </section>

    <div class="stack">
        <section class="card card-pad">
            <div class="card-title" style="margin-bottom:.7rem">Penandatangan</div>
            <div class="signer-card"><span class="avatar avatar-lg">{{ auth()->user()->initials() }}</span>
                <div><strong>{{ auth()->user()->name }}</strong><span>{{ $assignment->position_title }}</span><br><span>NIDN {{ auth()->user()->lecturerProfile?->nidn ?? '-' }}</span></div></div>
        </section>

        @if ($staffNotes->isNotEmpty())
            <section class="card card-pad"><div class="card-title" style="margin-bottom:.5rem">Catatan petugas</div>
                @foreach ($staffNotes as $n)<p style="font-size:.84rem;margin:.3rem 0"><strong>{{ $n->actor->name }}:</strong> {{ $n->note }}</p>@endforeach</section>
        @endif

        <section class="card card-pad">
            <div class="card-title" style="margin-bottom:.6rem">Persetujuan elektronik</div>
            <ol class="sign-steps"><li>Baca pratinjau surat di samping.</li><li>Centang pernyataan pemeriksaan.</li><li>Konfirmasi dengan kata sandi akun Anda.</li></ol>
            @if (! $certified)
                <div class="notice" style="margin-top:.9rem"><x-icon name="info" /><span>Ini <strong>persetujuan elektronik internal</strong> (terautentikasi, tercatat, dan dapat diverifikasi lewat QR). Bukan tanda tangan elektronik tersertifikasi PSrE.</span></div>
            @endif

            @if ($errors->has('action'))<div class="alert alert-danger" style="margin-top:.8rem"><x-icon name="alert" /><div>{{ $errors->first('action') }}</div></div>@endif
            <form method="POST" action="{{ route('surat.dosen.sign.store', $submission) }}" id="sign-form" data-no-loading>
                @csrf
                <input type="hidden" name="expected_step" value="{{ $submission->current_step_order }}">
                <div class="field" style="margin-top:1rem"><label class="field-label" for="note">Catatan <span class="muted">(opsional)</span></label><textarea class="textarea" id="note" name="note" rows="2" maxlength="1000">{{ old('note') }}</textarea></div>
                <label class="check"><input type="checkbox" name="confirm" value="1"> <span>Saya telah memeriksa isi surat dan menyatakan menyetujuinya.</span></label>
                @error('confirm')<div class="field-error">{{ $message }}</div>@enderror
                <div class="sign-actions">
                    <button type="button" class="btn btn-gold btn-block" id="sign-open" disabled><x-icon name="pen" /> Setujui & tanda tangani</button>
                </div>

                <dialog id="sign-confirm" class="modal">
                    <div class="modal-head"><h3>Konfirmasi penandatanganan</h3><button type="button" class="icon-btn" data-modal-close aria-label="Tutup"><x-icon name="x" /></button></div>
                    <div class="modal-body">
                        <p style="margin:0 0 1rem;font-size:.88rem">Anda akan menandatangani <strong>{{ $submission->letterType->name }}</strong> nomor <strong>{{ $submission->letter_number }}</strong> sebagai <strong>{{ $assignment->position_title }}</strong>. Setelah ditandatangani, isi surat tidak dapat diubah tanpa proses revisi resmi.</p>
                        <div class="field" style="margin:0"><label class="field-label" for="password">Masukkan kata sandi untuk konfirmasi<span class="req">*</span></label><input class="input @error('password') is-invalid @enderror" id="password" type="password" name="password" autocomplete="current-password">@error('password')<div class="field-error">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn btn-gold" id="sign-go"><x-icon name="badge-check" /> Tanda tangani sekarang</button></div>
                </dialog>
            </form>
            @if ($errors->has('password') || $errors->has('confirm'))@push('scripts')<script>document.getElementById('sign-confirm')?.showModal()</script>@endpush @endif

            <div class="row" style="margin-top:.8rem">
                <button type="button" class="btn btn-secondary btn-sm" style="flex:1" data-modal-open="d-revise"><x-icon name="refresh" /> Minta revisi</button>
                <button type="button" class="btn btn-ghost btn-sm" style="flex:1;color:var(--danger)" data-modal-open="d-reject"><x-icon name="x" /> Tolak</button>
            </div>
        </section>
    </div>
</div>

@foreach (['revise' => ['d-revise', 'Minta revisi', 'btn-gold', 'Kembalikan untuk revisi'], 'reject' => ['d-reject', 'Tolak pengajuan', 'btn-danger', 'Tolak pengajuan']] as $act => [$id, $title, $btn, $label])
    <x-modal :id="$id" :title="$title">
        <form method="POST" action="{{ route("surat.dosen.{$act}", $submission) }}">@csrf
            <input type="hidden" name="expected_step" value="{{ $submission->current_step_order }}">
            <div class="modal-body"><div class="field" style="margin:0"><label class="field-label">Alasan / catatan<span class="req">*</span></label><textarea class="textarea" name="note" required minlength="5" maxlength="1000"></textarea></div></div>
            <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn {{ $btn }}">{{ $label }}</button></div>
        </form>
    </x-modal>
@endforeach
@endsection
