@extends('layouts.app')
@section('title', 'Pengumuman')
@section('page', 'admin-announcements')
@section('content')
<x-page-header title="Pusat Pengumuman" desc="Pengumuman tampil di dashboard mahasiswa."><a href="{{ route('admin.announcements.create') }}" class="btn btn-primary"><x-icon name="plus" /> Pengumuman baru</a></x-page-header>
<x-data-table :headers="['Judul', 'Kategori', 'Status', 'Berakhir', '']">
    @forelse ($announcements as $a)<tr><td><div class="cell-title">{{ $a->title }}</div><div class="cell-sub">{{ $a->author?->name }} · {{ $a->created_at->diffForHumans() }}</div></td><td>{{ $categories[$a->category] ?? $a->category }}</td><td><span class="badge {{ $a->is_published ? 'badge-success' : 'badge-neutral' }}">{{ $a->is_published ? 'Tayang' : 'Draf' }}</span></td><td class="muted" style="font-size:.8rem">{{ $a->expires_at?->format('d/m/Y') ?? '—' }}</td>
        <td style="text-align:right;white-space:nowrap"><a class="btn btn-secondary btn-sm" href="{{ route('admin.announcements.edit', $a) }}">Ubah</a>
            <x-confirm-form :action="route('admin.announcements.destroy', $a)" method="DELETE" message="Hapus pengumuman ini?" label="Hapus" class="btn btn-ghost btn-sm" /></td></tr>
    @empty<tr><td colspan="5"><x-empty-state icon="megaphone" title="Belum ada pengumuman" /></td></tr>@endforelse
</x-data-table>
<x-pagination :paginator="$announcements" />
@endsection
