@extends('master')
@section('content')
    
    <div class="col-md-9 col-lg-10 p-4">
                    <x-breadcrumb :items="[
                        ['label' => 'Chi nhánh' . ($currentFacility && $currentFacility->branch ? ' (' . $currentFacility->branch->name . ')' : ''), 'url' => url('/')],
                        ['label' => 'Cơ sở' . ($currentFacility ? ' (' . $currentFacility->name . ')' : ''), 'url' => $currentFacility ? route('facility.index', ['branch_id' => $currentFacility->branch_id]) : url('/facilities')],
                        ['label' => 'Phòng'],
                    ]" />
                    <h2 class="page-heading">Danh sách phòng</h2>

                    {{-- Form lọc --}}
                    <form method="GET" action="{{ route('room.index') }}" class="row g-2 mb-4 p-3 bg-white rounded border">
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Tìm phòng..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select name="school_id" class="form-control">
                                <option value="">-- Cơ sở --</option>
                                @foreach($facilities as $fac)
                                    <option value="{{ $fac->id }}" {{ request('school_id') == $fac->id ? 'selected' : '' }}>{{ $fac->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="floor" class="form-control">
                                <option value="">-- Tầng --</option>
                                @foreach($floors as $floor)
                                    <option value="{{ $floor }}" {{ request('floor') == $floor ? 'selected' : '' }}>Tầng {{ $floor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="device_status" class="form-control">
                                <option value="">-- Trạng thái thiết bị --</option>
                                <option value="has_broken" {{ request('device_status') == 'has_broken' ? 'selected' : '' }}>Có máy hỏng</option>
                                <option value="has_borrowed" {{ request('device_status') == 'has_borrowed' ? 'selected' : '' }}>Có máy đang mượn</option>
                                <option value="has_maintenance" {{ request('device_status') == 'has_maintenance' ? 'selected' : '' }}>Có máy bảo dưỡng</option>
                                <option value="no_devices" {{ request('device_status') == 'no_devices' ? 'selected' : '' }}>Không có thiết bị</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm flex-grow-1"><i class="bi bi-funnel"></i> Lọc</button>
                            <a href="{{ route('room.index') }}" class="btn-custom btn-custom-secondary btn-custom-sm"><i class="bi bi-x-circle"></i> Xóa</a>
                        </div>
                    </form>

                    @if($room->count() == 0)
                        <div class="text-center py-5 text-muted">Không tìm thấy phòng nào.</div>
                    @endif

                    <div class="row g-3" id="facilitiesList">
                          @foreach($room as $fac)
                         <div class="col-md-4">
                            <x-card>
                                <h5>{{ $fac->room_name }}</h5>
                                <p><strong>Mã phòng:</strong> {{ $fac->room_code }}</p>
                                <p><strong>Tầng:</strong> {{ $fac->floor }}</p>
                                <div class="mb-2">
                                    <small class="text-muted">Thiết bị:</small>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <span class="badge-custom badge-good">Tổng: {{ $fac->devices_count }}</span>
                                        @if($fac->devices_available_count > 0)
                                            <span class="badge-custom badge-available">SD: {{ $fac->devices_available_count }}</span>
                                        @endif
                                        @if($fac->devices_borrowed_count > 0)
                                            <span class="badge-custom badge-borrowed">Mượn: {{ $fac->devices_borrowed_count }}</span>
                                        @endif
                                        @if($fac->devices_maintenance_count > 0)
                                            <span class="badge-custom badge-maintenance">BD: {{ $fac->devices_maintenance_count }}</span>
                                        @endif
                                        @if($fac->devices_broken_count > 0)
                                            <span class="badge-custom badge-broken">Hỏng: {{ $fac->devices_broken_count }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex gap-1 mt-2">
                                    <a href="{{ route('room.show', $fac->id) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                                        <i class="bi bi-eye"></i> Chi tiết
                                    </a>
                                    <a href="{{ route('devices.index', ['classroom_id' => $fac->id]) }}" class="btn-custom btn-custom-sm" style="background-color: var(--color-secondary); color: white;">
                                        <i class="bi bi-pc-display"></i> TB
                                    </a>
                                </div>
                            </x-card>
                        </div>
      @endforeach
                    </div>
    </div>
@endsection
