@props(['id', 'title', 'size' => null])
<dialog id="{{ $id }}" class="modal" @if ($size) style="width:min({{ $size }}, calc(100vw - 2rem))" @endif>
    <div class="modal-head"><h3>{{ $title }}</h3><button type="button" class="icon-btn" data-modal-close aria-label="Tutup"><x-icon name="x" /></button></div>
    {{ $slot }}
</dialog>
