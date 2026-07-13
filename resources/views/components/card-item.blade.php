@props(['type' => '', 'id' => ''])
<div class="col-12 col-sm-6 col-lg-4">
    <div class="card h-100" @if($type)data-type="{{ $type }}" @endif @if($id)data-id="{{ $id }}" @endif>
        <div class="card-body">
            {{ $slot }}
        </div>
    </div>
</div>