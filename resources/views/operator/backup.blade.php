@extends('layouts.app')
@section('title', 'Cadangan Data')
@section('content')
<section class="panel prose">
    <p>Berkas ZIP memuat isi database dan seluruh unggahan, termasuk data pribadi pada aspirasi. Simpan di tempat terbatas.</p>
    <form method="post" action="{{ route('operator.backup.download') }}">@csrf<button class="btn btn-primary"><x-icon name="download"/>Unduh cadangan</button></form>
    <h2>Cara memulihkan</h2>
    <ol><li>Siapkan database kosong lalu jalankan <code>php artisan migrate</code>.</li><li>Jalankan <code>php artisan cadangan:pulihkan /path/cadangan.zip</code>.</li><li>Jalankan <code>php artisan storage:link</code>.</li></ol>
</section>
@endsection
