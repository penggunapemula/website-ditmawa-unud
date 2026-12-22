@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false])
@php
    $bag = str_replace(['[', ']'], ['.', ''], $name);
    $fieldId = $attributes->get('id', $name);
@endphp
<div class="field">
    <label for="{{ $fieldId }}" class="field-label">{{ $label }}@if ($required)<span class="req">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="4" {{ $attributes->merge(['id' => $fieldId])->class(['textarea', 'is-invalid' => $errors->has($bag)]) }}>{{ old($bag, $value) }}</textarea>
    @elseif ($type === 'file')
        <input type="file" name="{{ $name }}[]" multiple {{ $attributes->merge(['id' => $fieldId])->class(['input']) }}>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($bag, $value) }}" {{ $attributes->merge(['id' => $fieldId])->class(['input', 'is-invalid' => $errors->has($bag)]) }}>
    @endif
    @if ($hint)<div class="field-hint">{{ $hint }}</div>@endif
    @error($bag)<div class="field-error">{{ $message }}</div>@enderror
</div>
