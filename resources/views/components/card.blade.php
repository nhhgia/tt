{{-- Card Component --}}
{{-- Usage: 
    <x-card>
        <x-slot:header>Tiêu đề</x-slot:header>
        Nội dung...
        <x-slot:footer>Footer</x-slot:footer>
    </x-card>
--}}
@props(['header' => null, 'footer' => null, 'class' => ''])

<div class="card-custom {{ $class }}" {{ $attributes }}>
    @if($header)
        <div class="card-header">
            {{ $header }}
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>