@extends('layouts.public')
@section('title', 'Informasi PKM')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Informasi PKM</h1>
<h2 class="mb-2 font-semibold">Periode dibuka</h2>
<ul class="mb-6 text-sm">@forelse ($periods as $p)<li>{{ $p->name }}: {{ $p->open_at->format('d M Y') }} – {{ $p->close_at->format('d M Y') }}</li>@empty<li class="text-slate-500">Tidak ada periode yang dibuka.</li>@endforelse</ul>
<h2 class="mb-2 font-semibold">Skema PKM</h2>
<div class="mb-6 grid gap-3 md:grid-cols-2">
    @foreach ($schemes as $s)<div class="rounded-lg border bg-white p-3 text-sm"><b>{{ $s->code }}</b> — {{ $s->name }}<div class="text-xs text-slate-500">{{ $s->min_members }}–{{ $s->max_members }} anggota</div></div>@endforeach
</div>
<h2 class="mb-2 font-semibold">Proposal yang didanai</h2>
<ul class="text-sm">@forelse ($funded as $f)<li>{{ $f->title }} ({{ $f->team->scheme->code }})</li>@empty<li class="text-slate-500">Belum ada.</li>@endforelse</ul>
@endsection
