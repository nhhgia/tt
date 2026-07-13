@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'required' => true, 'value' => ''])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }} @if($required)<span class="text-danger">*</span>@endif
    </label>
    <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror"
           id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}" @if($required)required @endif
           @if($placeholder)placeholder="{{ $placeholder }}" @endif>
</div>