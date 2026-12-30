@section('title', 'Pratinjau '.$resource->label)
<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.head', ['site' => app(\App\Support\Settings::class)])<meta name="robots" content="noindex"></head>
<body class="public"><main class="article wrap-narrow">
    <p class="note note-warn">Pratinjau {{ $resource->label }}. Belum disimpan.</p>
    @foreach($rows as $label => $value)
        @if($loop->first)<h1>{{ $value }}</h1>@else<h2>{{ $label }}</h2><div class="prose">{!! nl2br(e($value)) !!}</div>@endif
    @endforeach
    @if($attachment)
        <h2>Berkas: {{ $attachment['name'] }}</h2>
        @if($attachment['src'])<iframe class="doc-preview" src="{{ $attachment['src'] }}" title="Isi {{ $attachment['name'] }}"></iframe>
        @else<p>Jenis berkas ini tidak bisa ditampilkan di peramban. Pengunjung akan mengunduhnya.</p>@endif
    @endif
</main></body>
</html>
