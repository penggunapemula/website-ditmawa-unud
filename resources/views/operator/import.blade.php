@extends('layouts.app')
@section('title', 'Impor '.$resource->label)
@section('content')
<form method="post" action="{{ route('operator.import.preview', $resource->key) }}" enctype="multipart/form-data" class="panel form" data-busy>@csrf
    <p><a href="{{ route('operator.import.template', $resource->key) }}">Unduh templat CSV</a>. Isi, lalu unggah sebagai CSV atau XLSX (maksimal 500 baris).</p>
    <label for="file">Berkas</label><input id="file" type="file" name="file" accept=".csv,.xlsx" required><button class="btn btn-primary">Pratinjau</button>
</form>
@if($preview)
<section class="panel"><h2>{{ count($preview['valid']) }} baris siap diimpor, {{ count($preview['errors']) }} baris galat</h2>
    @if($preview['errors'])<div class="note note-error"><ul>@foreach($preview['errors'] as $line => $message)<li>Baris {{ $line }}: {{ $message }}</li>@endforeach</ul></div>@endif
    @if($preview['valid'])
        <div class="table-wrap"><table class="table"><thead><tr>@foreach($resource->import as $title)<th>{{ $title }}</th>@endforeach</tr></thead><tbody>@foreach(array_slice($preview['valid'], 0, 20) as $row)<tr>@foreach($resource->import as $column => $title)<td>{{ Str::limit($row[$column] ?? '', 40) }}</td>@endforeach</tr>@endforeach</tbody></table></div>
        <form method="post" action="{{ route('operator.import.store', $resource->key) }}">@csrf<button class="btn btn-primary">Impor sebagai draf</button></form>
    @endif
</section>
@endif
@endsection
