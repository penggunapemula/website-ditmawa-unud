@extends('layouts.app')
@section('title', 'Pengguna & Hak Akses')
@section('page', 'admin-users')
@section('content')
<x-page-header title="Pengguna & Hak Akses" desc="Kelola akun mahasiswa, dosen, dan admin beserta hak aksesnya."><a href="{{ route('admin.users.create') }}" class="btn btn-primary"><x-icon name="plus" /> Akun baru</a></x-page-header>
<form method="GET" class="filters"><input class="input grow" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email…">
    <select class="select" name="role"><option value="">Semua role</option>@foreach ($roles as $r)<option value="{{ $r->value }}" @selected(request('role') === $r->value)>{{ $r->label() }}</option>@endforeach</select><button class="btn btn-secondary"><x-icon name="search" /> Cari</button></form>
<x-data-table :headers="['Pengguna', 'Role', 'Status', '']">
    @foreach ($users as $u)<tr><td><div class="row" style="flex-wrap:nowrap"><span class="avatar">{{ $u->initials() }}</span><div><div class="cell-title">{{ $u->name }}</div><div class="cell-sub">{{ $u->email }}</div></div></div></td><td>{{ $u->role->label() }}</td><td><span class="badge {{ $u->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td style="text-align:right"><a class="btn btn-secondary btn-sm" href="{{ route('admin.users.edit', $u) }}">Ubah</a></td></tr>@endforeach
</x-data-table>
<x-pagination :paginator="$users" />
@endsection
