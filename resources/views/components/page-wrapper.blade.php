@props(['title' => '', 'grid' => 'card-grid-md'])
<div class="col-12 p-4">
    @if($title)
        <h2 class="mb-4">{{ $title }}</h2>
    @endif
    <div class="row card-grid {{ $grid }}">
        {{ $slot }}
    </div>
</div>