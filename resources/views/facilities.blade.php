@extends('master')
@section('title', 'Danh sách Cơ sở' . ($branchName ? ' - ' . $branchName : ''))

@section('navbar-actions')
    <x-back-button href="{{ route('branch.index') }}" />
@endsection

@section('content')
    <div class="col-12 p-4">
        <div class="d-flex justify-content-end mb-3">
            @if($branchId)
                <a href="{{ route('facility.create', ['branch_id' => $branchId]) }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus me-1"></i> Thêm cơ sở
                </a>
            @endif
        </div>

        <div class="row card-grid card-grid-fac">
            @forelse($facy as $fac)
                <x-card-item type="facility" :id="$fac->id">
                    <h5>{{ $fac->name }}</h5>
                    <p><strong>Số lượng phòng: {{ $fac->room_count }}</strong></p>
                    <p class="text-body fs-6">Địa chỉ: {{ $fac->address }}</p>
                    <a href="{{ route('room.index', ['school_id' => $fac->id]) }}">
                        <button class="btn btn-primary btn-sm mt-2">Xem danh sách phòng</button>
                    </a>
                </x-card-item>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Chi nhánh này chưa có cơ sở nào.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection