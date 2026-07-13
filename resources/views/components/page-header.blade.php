@props(['title'])
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ $title }}</h2>
    {{ $slot }}
</div>