{{-- Detail surat bagi petugas. Variabel: $area, $submission, $timeline, $canProcess --}}
<x-page-header :title="$submission->letterType->name" :desc="$submission->registration_number.' · '.$submission->student->name">
    <x-status-badge :status="$submission->status" />
</x-page-header>

<div class="detail-layout">
    <div class="stack">
        <section class="card"><div class="card-head"><div class="card-title">Data mahasiswa & pengajuan</div></div>@include('modules.surat.partials.summary', ['showStudent' => true])</section>
        <section class="card"><div class="card-head"><div><div class="card-title">Dokumen persyaratan</div><div class="card-sub">Periksa kelengkapan sebelum meneruskan</div></div></div>@include('modules.surat.partials.documents')</section>
        <section class="card">
            <div class="card-head"><div class="card-title">Pratinjau surat</div><span class="badge badge-neutral">Draf</span></div>
            @include('modules.surat.partials.document-preview')
        </section>
        <section class="card"><div class="card-head"><div class="card-title">Riwayat proses</div></div>@include('modules.surat.partials.approval-history')</section>
    </div>

    <div class="stack action-card">
        @if ($canProcess)
            <section class="card card-pad">
                <div class="card-title">Tindakan Anda</div>
                <p class="muted" style="font-size:.82rem;margin:.2rem 0 1rem">{{ $submission->currentActor()?->label() }}</p>
                @if ($errors->has('action'))<div class="alert alert-danger"><x-icon name="alert" /><div>{{ $errors->first('action') }}</div></div>@endif
                <form method="POST" action="{{ route("surat.{$area}.forward", $submission) }}" data-confirm="Teruskan surat ke tahap berikutnya?">
                    @csrf
                    <input type="hidden" name="expected_step" value="{{ $submission->current_step_order }}">
                    <div class="field"><label class="field-label" for="note">Catatan <span class="muted">(opsional)</span></label><textarea class="textarea" id="note" name="note" rows="3" maxlength="1000" placeholder="Catatan administrasi untuk tahap berikutnya"></textarea></div>
                    <button class="btn btn-success btn-block"><x-icon name="check-circle" /> Berkas lengkap, teruskan</button>
                </form>
                <div class="row" style="margin-top:.7rem">
                    <button type="button" class="btn btn-secondary btn-sm" style="flex:1" data-modal-open="revise-modal"><x-icon name="refresh" /> Minta revisi</button>
                    <button type="button" class="btn btn-ghost btn-sm" style="flex:1;color:var(--danger)" data-modal-open="reject-modal"><x-icon name="x" /> Tolak</button>
                </div>
            </section>
            @foreach (['revise' => ['revise-modal', 'Minta revisi kepada mahasiswa', 'Jelaskan apa yang perlu diperbaiki. Catatan ini akan dibaca mahasiswa.', 'btn-gold', 'Kembalikan untuk revisi'], 'reject' => ['reject-modal', 'Tolak pengajuan', 'Tuliskan alasan penolakan. Pengajuan yang ditolak tidak dapat dilanjutkan.', 'btn-danger', 'Tolak pengajuan']] as $act => [$id, $title, $hint, $btn, $label])
                <x-modal :id="$id" :title="$title">
                    <form method="POST" action="{{ route("surat.{$area}.{$act}", $submission) }}">
                        @csrf
                        <input type="hidden" name="expected_step" value="{{ $submission->current_step_order }}">
                        <div class="modal-body"><div class="field" style="margin:0"><label class="field-label" for="note-{{ $act }}">Catatan<span class="req">*</span></label><textarea class="textarea" id="note-{{ $act }}" name="note" required minlength="5" maxlength="1000"></textarea><div class="field-hint">{{ $hint }}</div></div></div>
                        <div class="modal-foot"><button type="button" class="btn btn-ghost" data-modal-close>Batal</button><button class="btn {{ $btn }}">{{ $label }}</button></div>
                    </form>
                </x-modal>
            @endforeach
        @else
            <section class="card card-pad"><div class="card-title">Tindakan</div>
                <p class="muted" style="font-size:.84rem;margin-top:.4rem">Tidak ada tindakan yang menunggu Anda pada surat ini. Status saat ini: <strong>{{ $submission->statusMessage() }}</strong>.</p></section>
        @endif
        <section class="card"><div class="card-head"><div class="card-title">Perjalanan surat</div></div>@include('modules.surat.partials.timeline')</section>
    </div>
</div>
