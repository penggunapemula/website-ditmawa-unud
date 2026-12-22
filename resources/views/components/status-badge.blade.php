@props(['status'])
{{-- Enum status modul: label() + tone() (info|success|warning|danger|neutral) atau color() berupa kelas badge. --}}
@if (method_exists($status, 'tone'))
    <span class="badge badge-{{ $status->tone() }}">{{ $status->label() }}</span>
@else
    <span class="badge {{ $status->color() }}">{{ $status->label() }}</span>
@endif
