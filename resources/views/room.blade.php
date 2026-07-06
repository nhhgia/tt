@extends('master')
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <h2>Danh sách phòng tại {{ $room->first()->facility->name ?? '...' }} </h2>

        <form method="get" class="row g-2 mb-4">
            <input type="hidden" name="school_id" value="{{ request('school_id') }}">

            <div class="col-sm-3">
                <label class="form-label">Chọn tầng</label>
                <select name="floor" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($floorOptions as $floor)
                        <option value="{{ $floor }}" {{ (string)($filters['floor'] ?? '') === (string)$floor ? 'selected' : '' }}>
                            Tầng {{ $floor }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-3">
                <label class="form-label">Số lượng máy cần dùng</label>
                <input type="number" name="devices_min" class="form-control" min="0" value="{{ $filters['devices_min'] ?? '' }}">
            </div>

            <div class="col-sm-2 align-self-end">
                <button type="submit" class="btn btn-primary w-100">Lọc</button>
            </div>
        </form>

        <div class="row" id="facilitiesList">
            @foreach($room as $fac)
                <div class="col-md-6 col-xl-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5>{{ $fac->room_name }}</h5>
                            <p><strong>Mã phòng:</strong> {{ $fac->room_code }}</p>
                            <p><strong>Tổng số thiết bị:</strong> {{ $fac->devices_total_count }}</p>
                            <p><strong>Số máy trong phòng:</strong> {{ $fac->devices_count }}</p>
                            <p>
                                <span class="badge bg-success text-white border border-dark">Tốt: {{ $fac->good_devices_count }}</span>
                                <span class="badge bg-warning text-dark border border-dark">Lỗi nhẹ: {{ $fac->fair_devices_count }}</span>
                                <span class="badge bg-danger text-white border border-dark">Cần bảo trì: {{ $fac->bad_devices_count }}</span>
                            </p>
                            <p class="text-body fs-6">Tầng {{ $fac->floor }}</p>
                            <a href="{{ route('devices.index', ['classroom_id' => $fac->id]) }}">
                                <button class="btn btn-primary btn-sm mt-2">Xem danh sách thiết bị</button>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection