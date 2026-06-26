{{-- Badge Component --}}
{{-- Usage: <x-badge type="success" text="Hoàn thành" /> --}}
@props(['type' => 'default', 'text' => ''])

@php
    $class = match($type) {
        'good', 'success', 'available', 'completed' => 'badge-good',
        'fair', 'info', 'in_progress' => 'badge-fair',
        'bad', 'danger', 'broken' => 'badge-bad',
        'warning', 'borrowed' => 'badge-borrowed',
        'maintenance' => 'badge-maintenance',
        default => 'badge-secondary',
    };
@endphp

<span class="badge-custom {{ $class }}" {{ $attributes }}>
    {{ $text }}
</span>