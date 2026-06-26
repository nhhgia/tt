@extends('master')
@section('content')
   
    <div class="col-md-9 col-lg-10 p-4">
        @if(isset($category))
            <x-breadcrumb :items="[
                ['label' => 'Phân loại', 'url' => route('categories.index')],
                ['label' => $category->name],
            ]" />
            <h2 class="page-heading">Danh sách thiết bị: {{ $category->name }}</h2>
        @elseif(isset($filterLabel))
            <x-breadcrumb :items="[
                ['label' => 'Tình trạng TB', 'url' => route('devices.statusList')],
                ['label' => $filterLabel],
            ]" />
            <h2 class="page-heading">Danh sách thiết bị: {{ $filterLabel }}</h2>
        @else
            <x-breadcrumb :items="[
                ['label' => 'Chi nhánh' . ($currentClassroom && $currentClassroom->facility && $currentClassroom->facility->branch ? ' (' . $currentClassroom->facility->branch->name . ')' : ''), 'url' => url('/')],
                ['label' => 'Cơ sở' . ($currentClassroom && $currentClassroom->facility ? ' (' . $currentClassroom->facility->name . ')' : ''), 'url' => $currentClassroom && $currentClassroom->facility ? route('facility.index', ['branch_id' => $currentClassroom->facility->branch_id]) : url('/facilities')],
                ['label' => 'Phòng' . ($currentClassroom ? ' (' . $currentClassroom->room_name . ')' : ''), 'url' => $currentClassroom ? route('room.show', $currentClassroom->id) : url('/room')],
                ['label' => 'Thiết bị'],
            ]" />
            <h2 class="page-heading">Danh sách thiết bị: phòng {{ $de->first()?->classroom?->room_code ?? '' }}</h2>
        @endif
        
        <div class="mb-3">
            <a href="{{ route('devices.create') }}" class="btn-custom btn-custom-primary">
                <i class="bi bi-plus-lg"></i> Thêm thiết bị
            </a>
        </div>

        <div class="row g-3" id="devicesList">
            @foreach($de as $fac)
                <div class="col-md-6 col-lg-4">
                    <x-card>
                        <h5>{{ $fac->name }}</h5>
                        <p><strong>Mã thiết bị:</strong> {{ $fac->device_code }}</p>
                        <p><strong>Danh mục:</strong> {{ $fac->category->name }}</p>
                        <p><strong>Series:</strong> {{ $fac->serial_number }}</p>
                        <p><strong>Ngày mua:</strong> {{ $fac->purchase_date }}</p>
                        <p><strong>Bảo hành:</strong> {{ $fac->warranty_end }}</p>
                        <p><strong>Tình trạng:</strong> 
                            <x-badge :type="$fac->condition_status" :text="$fac->condition_status" />
                        </p>
                        <div class="d-flex gap-1 mt-2 flex-wrap">
                            <a href="{{ route('devices.show', $fac->id) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                                <i class="bi bi-eye"></i> Chi tiết
                            </a>
                            <a href="{{ route('devices.edit', $fac->id) }}?return_url={{ url()->full() }}" class="btn-custom btn-custom-sm" style="background-color: #f59e0b; color: white;">
                                <i class="bi bi-pencil"></i> Sửa
                            </a>
                            <form action="{{ route('devices.destroy', $fac->id) }}" method="POST" onsubmit="return confirm('Xóa thiết bị {{ $fac->name }}?')" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-custom btn-custom-sm" style="background-color: #ef4444; color: white;">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </x-card>
                </div>
            @endforeach
        </div>
    </div>

@endsection
