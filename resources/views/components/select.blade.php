@props(['label', 'name', 'options', 'selected' => null, 'multiple' => false, 'placeholder' => '— Pilih —', 'required' => false])
@php
    $current = collect(old($name, $selected))->map(fn ($v) => (string) $v)->all();
    $fieldId = $attributes->get('id', $name);
@endphp
<div class="field">
    <label for="{{ $fieldId }}" class="field-label">{{ $label }}@if ($required)<span class="req">*</span>@endif</label>
    <select name="{{ $name }}{{ $multiple ? '[]' : '' }}" @if ($multiple) multiple size="5" @endif {{ $attributes->merge(['id' => $fieldId])->class(['select', 'is-invalid' => $errors->has($name)]) }}>
        @unless ($multiple)<option value="">{{ $placeholder }}</option>@endunless
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected(in_array((string) $value, $current, true))>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)<div class="field-error">{{ $message }}</div>@enderror
    @error($name.'.*')<div class="field-error">{{ $message }}</div>@enderror
</div>
