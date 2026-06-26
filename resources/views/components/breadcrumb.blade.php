{{-- Breadcrumb Component --}}
{{-- Usage: <x-breadcrumb :items="[['label' => 'Chi nhánh', 'url' => '/'], ['label' => 'Cơ sở']]" /> --}}
@props(['items' => []])

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size: 0.875rem;">
        @foreach($items as $index => $item)
            @if(isset($item['url']) && $index < count($items) - 1)
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" style="color: var(--color-primary); text-decoration: none;">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--color-dark); font-weight: 500;">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>