@extends('master')
@section('title', 'Danh sách Chi nhánh')

@section('content')
    <div class="col-12 p-4">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('branch.create') }}" class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i> Thêm chi nhánh mới
            </a>
        </div>

        <div class="row card-grid card-grid-sm">
            @forelse($branches as $branch)
                <x-card-item type="branch" :id="$branch->id">
                    <h5 class="fw-bold">{{ $branch->name }}</h5>
                    <p class="mb-1">{{ $branch->address }}</p>
                    <p class="mb-0">{{ $branch->phone ?: 'Không có số điện thoại' }}</p>
                    <p class="mb-0 mt-1"><strong>Số lượng cơ sở:</strong> {{ $branch->facility_count }}</p>
                    <a href="{{ route('facility.index', ['branch_id' => $branch->id]) }}">
                        <button class="btn btn-primary btn-sm mt-2">Xem cơ sở &rarr;</button>
                    </a>
                </x-card-item>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Chưa có chi nhánh nào.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection