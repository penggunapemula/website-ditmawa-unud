@props(['action', 'message', 'label', 'class' => 'btn btn-secondary btn-sm', 'method' => 'POST'])
<form method="POST" action="{{ $action }}" data-confirm="{{ $message }}" style="display:inline">
    @csrf @if ($method !== 'POST') @method($method) @endif
    <button class="{{ $class }}">{{ $label }}</button>
</form>
