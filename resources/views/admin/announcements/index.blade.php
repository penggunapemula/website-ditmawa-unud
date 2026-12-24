@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
@include('operator.partials.list', ['type' => 'pengumuman', 'indexRoute' => 'admin.announcements.index', 'createRoute' => route('admin.announcements.create'), 'paginator' => $announcements,
    'rows' => $announcements->getCollection()->map(fn ($a) => ['id' => $a->id, 'title' => $a->title, 'image' => null,
        'meta' => ($categories[$a->category] ?? $a->category).' · '.($a->expires_at ? 'berakhir '.$a->expires_at->translatedFormat('d M Y') : 'tanpa batas waktu'),
        'live' => $a->is_published, 'state' => $a->is_published ? ($a->expires_at?->endOfDay()->isPast() ? 'Berakhir' : 'Tayang') : 'Draf',
        'edit' => route('admin.announcements.edit', $a), 'destroy' => route('admin.announcements.destroy', $a)])])
@endsection
