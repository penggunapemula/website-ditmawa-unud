@extends('layouts.public')
@section('title', 'Hasil Verifikasi')
@push('head') @vite('resources/css/pages/surat-verification.css') @endpush
@section('content')
@php
    $found = $result['found']; $valid = $result['valid'];
    $token = $result['token']; $s = $token?->submission; $sig = $token?->signature;
    $labels = ['signature_active' => 'Tanda tangan masih berlaku', 'signature_authentic' => 'Data tanda tangan asli (tidak dimanipulasi)', 'content_unchanged' => 'Isi surat sama dengan saat ditandatangani', 'document_completed' => 'Seluruh tahap persetujuan selesai', 'file_intact' => 'Berkas PDF akhir utuh'];
@endphp
<div class="verify-wrap">
    <div class="verify-result">
        <div class="verify-banner {{ ! $found ? 'is-unknown' : ($valid ? 'is-valid' : 'is-invalid') }}">
            <x-icon :name="! $found ? 'info' : ($valid ? 'shield' : 'alert')" />
            <div><h1>{{ ! $found ? 'Dokumen tidak ditemukan' : ($valid ? 'Dokumen terverifikasi' : 'Dokumen tidak dapat diverifikasi') }}</h1>
                <p>{{ $valid ? 'Dokumen ini tercatat dan disetujui melalui Sistem Informasi Kemahasiswaan UNUD.' : ($result['reason'] ?? '') }}</p></div>
        </div>
        @if ($found)
            <div class="verify-body">
                <dl class="kv">
                    <dt>Jenis surat</dt><dd>{{ $s->letterType->name }}</dd>
                    <dt>Nomor surat</dt><dd>{{ $s->letter_number }}</dd>
                    <dt>No. registrasi</dt><dd>{{ $s->registration_number }}</dd>
                    <dt>Mahasiswa</dt><dd>{{ $s->student_snapshot['name'] ?? '-' }} ({{ $s->student_snapshot['nim'] ?? '-' }})</dd>
                    <dt>Unit</dt><dd>{{ $s->studyProgram->name }} · {{ $s->faculty->name }}</dd>
                    <dt>Penandatangan</dt><dd>{{ $sig->signer_name }}<br><span class="muted">{{ $sig->signer_position }}</span></dd>
                    <dt>Waktu persetujuan</dt><dd>{{ $sig->signed_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('j F Y, H:i') }} {{ config('surat.timezone_label') }}</dd>
                    <dt>Jenis tanda tangan</dt><dd>Persetujuan elektronik internal</dd>
                </dl>
                <ul class="check-list">
                    @foreach ($result['checks'] as $key => $ok)
                        <li class="{{ $ok ? 'ok' : 'bad' }}"><x-icon :name="$ok ? 'check-circle' : 'x'" /> <span style="color:var(--text)">{{ $labels[$key] }}</span></li>
                    @endforeach
                </ul>
                <div class="verify-note"><strong>Catatan:</strong> ini adalah persetujuan elektronik internal institusi dengan jejak audit, bukan tanda tangan elektronik tersertifikasi oleh PSrE. Hubungi bagian Kemahasiswaan bila memerlukan konfirmasi lebih lanjut.</div>
            </div>
        @endif
    </div>
    <p style="text-align:center;margin-top:1rem"><a class="link" href="{{ route('surat.verify.index') }}">Periksa dokumen lain</a></p>
</div>
@endsection
