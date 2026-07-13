@props(['cancelUrl', 'cancelLabel' => 'Hủy'])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-primary">{{ $slot }}</button>
    <a href="{{ $cancelUrl }}" class="btn btn-secondary">{{ $cancelLabel }}</a>
</div>