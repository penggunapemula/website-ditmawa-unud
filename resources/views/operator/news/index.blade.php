@extends('layouts.app')
@section('title','Manajemen Berita')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat'],['label'=>'Berita']]" />
@endsection
@section('content')
<x-page-header title="Manajemen Berita" description="Kelola berita Direktorat Kemahasiswaan." :actions="[['label'=>'Tambah Berita','route'=>route('operator.news.create'),'icon'=>'plus','primary'=>true]]" />
<div class="surface-card" data-filterable>
<table class="table"><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
@forelse($news as $item)<tr><td><strong>{{ $item->title }}</strong></td><td>{{ $item->category?->name ?? '-' }}</td><td>{{ $item->status }}</td><td>{{ optional($item->published_at)->translatedFormat('d M Y') ?: '-' }}</td><td class="table-actions"><a href="{{ route('public.news.show',$item) }}" target="_blank" class="btn btn-secondary btn-sm">Preview</a><a href="{{ route('operator.news.edit',$item) }}" class="btn btn-secondary btn-sm">Edit</a><form method="post" action="{{ route('operator.news.destroy',$item) }}" data-confirm="Hapus berita ini?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@empty<tr><td colspan="5">Belum ada berita.</td></tr>@endforelse
</tbody></table>
</div>
<div class="pagination">{{ $news->links() }}</div>
@endsection
