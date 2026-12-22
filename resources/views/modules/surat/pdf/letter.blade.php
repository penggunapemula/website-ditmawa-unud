<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $submission->letterType->name }} — {{ $submission->registration_number }}</title>
<style>
    @page { margin: 42pt 56pt 62pt 56pt; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 11pt; color: #111; line-height: 1.5; }
    .kop { text-align: center; border-bottom: 3px double #10294f; padding-bottom: 8pt; }
    .kop .inst { font-size: 17pt; font-weight: bold; color: #10294f; letter-spacing: .5pt; }
    .kop .fac { font-size: 12.5pt; font-weight: bold; text-transform: uppercase; }
    .kop .prodi { font-size: 10pt; }
    .kop .addr { font-size: 8.5pt; color: #555; }
    h1 { text-align: center; font-size: 13pt; text-transform: uppercase; margin: 24pt 0 2pt; }
    .nomor { text-align: center; font-size: 10.5pt; margin-bottom: 20pt; }
    p { margin: 0 0 7pt; text-align: justify; }
    table.rows { border-collapse: collapse; margin: 0 0 3pt 14pt; }
    table.rows td { vertical-align: top; padding: 0 0 2pt; }
    table.rows td.l { width: 105pt; } table.rows td.c { width: 12pt; }
    .gap { height: 6pt; }
    .tgl { text-align: right; margin: 18pt 0 8pt; }
    table.sign { width: 100%; border-collapse: separate; border-spacing: 8pt 0; margin-left: -8pt; page-break-inside: avoid; }
    table.sign td.box { width: 50%; vertical-align: top; border: 1px solid #c9d2e6; background: #f6f8fd; padding: 8pt 10pt; }
    .sig-tag { font-size: 8pt; font-weight: bold; color: #10294f; text-transform: uppercase; letter-spacing: .4pt; }
    .sig-pos { font-size: 9pt; margin: 2pt 0 5pt; }
    .sig-name { font-size: 10.5pt; font-weight: bold; line-height: 1.25; }
    .sig-meta { font-size: 8.5pt; color: #444; line-height: 1.3; }
    .sig-code { font-size: 7.5pt; color: #777; margin-top: 5pt; }
    .pending { font-size: 9.5pt; color: #666; margin-top: 18pt; }
    .foot { position: fixed; left: 0; right: 0; bottom: -44pt; font-size: 7pt; color: #666; border-top: 1px solid #ccc; padding-top: 4pt; }
</style>
</head>
<body>
<div class="foot">
    @if ($final)
        Dokumen ini disetujui secara elektronik melalui sistem internal (bukan tanda tangan elektronik tersertifikasi PSrE). Verifikasi keaslian melalui QR Code.
    @else
        PRATINJAU — dokumen belum ditandatangani dan belum sah.
    @endif
    <br>Reg. {{ $submission->registration_number }} · Revisi {{ $submission->revision_no }}
</div>

<div class="kop">
    <div class="inst">{{ $head['institution'] }}</div>
    <div class="fac">{{ $submission->faculty->name }}</div>
    <div class="prodi">Program Studi {{ $submission->studyProgram->name }}</div>
    <div class="addr">{{ $head['address'] }}</div>
</div>

<h1>{{ $submission->letterType->name }}</h1>
<div class="nomor">Nomor: {{ $submission->letter_number ?: '(diberikan saat penandatanganan)' }}</div>

@foreach ($bodyLines as $line)
    @if ($line['type'] === 'row')
        <table class="rows"><tr><td class="l">{{ $line['label'] }}</td><td class="c">:</td><td>{{ $line['text'] }}</td></tr></table>
    @elseif ($line['type'] === 'gap')
        <div class="gap"></div>
    @else
        <p>{{ $line['text'] }}</p>
    @endif
@endforeach

@if ($signatures->isNotEmpty())
    <div class="tgl">{{ $dateText }}</div>
    @foreach ($signatures->chunk(2) as $row)
        <table class="sign"><tr>
            @foreach ($row as $sig)
                <td class="box">
                    <div class="sig-tag">Disetujui secara elektronik</div>
                    <div class="sig-pos">{{ $sig->signer_position }}</div>
                    <table><tr>
                        @if ($sig->qr_uri)<td style="width:62pt;vertical-align:top"><img src="{{ $sig->qr_uri }}" width="58" height="58" alt="QR"></td>@endif
                        <td style="vertical-align:top">
                            <div class="sig-name">{{ $sig->signer_name }}</div>
                            <div class="sig-meta">
                                @if ($sig->signer_identifier)NIDN {{ $sig->signer_identifier }}<br>@endif
                                {{ $sig->signed_at->copy()->timezone($tz)->format('d/m/Y H:i') }} {{ $tzLabel }}
                            </div>
                        </td>
                    </tr></table>
                    <div class="sig-code">Kode: {{ strtoupper(substr($sig->signature_hash, 0, 12)) }}</div>
                </td>
            @endforeach
            @if ($row->count() === 1)<td style="width:50%"></td>@endif
        </tr></table>
    @endforeach
@else
    <div class="pending">Persetujuan elektronik akan ditambahkan setelah pejabat berwenang menyetujui surat ini.</div>
@endif
</body>
</html>
