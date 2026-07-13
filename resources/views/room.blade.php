@extends('master')
@section('title', 'Danh sách phòng' . ($room->first()?->facility?->name ? ' tại ' . $room->first()->facility->name : ''))

@section('navbar-actions')
    @if($branchId)
        <x-back-button href="{{ route('facility.index', ['branch_id' => $branchId]) }}" />
    @endif
@endsection

@section('content')
    <div class="col-12 p-4">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('room.create', ['school_id' => $schoolId]) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i> Thêm phòng
            </a>
        </div>

        <div class="row card-grid card-grid-room">
            @forelse($room as $fac)
                <x-card-item type="room" :id="$fac->id">
                    <h5>{{ $fac->room_name }}</h5>
                    <p><strong>Mã phòng: {{ $fac->room_code }}</strong></p>
                    <p class="text-body fs-6">Tầng {{ $fac->floor }}</p>
                    <p class="mb-0"><strong>Số lượng thiết bị:</strong> {{ $fac->devices_count }}</p>
                    <a href="{{ route('devices.index', ['classroom_id' => $fac->id]) }}">
                        <button class="btn btn-primary btn-sm mt-2">Xem danh sách thiết bị</button>
                    </a>
                </x-card-item>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Cơ sở này chưa có phòng nào.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection