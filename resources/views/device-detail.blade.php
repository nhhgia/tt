@extends('master')
@section('title', 'Chi tiết: ' . $device->name)

@section('navbar-actions')
    <x-back-button href="{{ route('devices.index', ['classroom_id' => $device->classroom_id]) }}" />
@endsection

@section('content')
<div class="col-12 p-4">

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">{{ $device->name }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Mã thiết bị:</strong> <span class="text-danger fw-bold">{{ $device->device_code }}</span></p>
                    <p><strong>Thương hiệu:</strong> {{ $device->brand ?? 'N/A' }}</p>
                    <p><strong>Model:</strong> {{ $device->model ?? 'N/A' }}</p>
                    <p><strong>Số Serial:</strong> {{ $device->serial_number ?? 'N/A' }}</p>
                    <p><strong>Mã QR:</strong> {{ $device->qr_code ?? 'N/A' }}</p>
                    <p><strong>Danh mục:</strong> <span class="badge bg-secondary">{{ $device->category->name ?? 'N/A' }}</span></p>
                    <p><strong>Phòng:</strong> {{ $device->classroom->room_code ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Ngày mua:</strong> {{ $device->purchase_date ?? 'N/A' }}</p>
                    <p><strong>Hết hạn bảo hành:</strong> {{ $device->warranty_end ?? 'N/A' }}</p>
                    <p><strong>Giá trị:</strong> <span class="text-success fw-bold">{{ $device->price ? number_format($device->price, 0, ',', '.') : '0' }} VNĐ</span></p>
                    <p><strong>Trạng thái hoạt động:</strong>
                        @if($device->status === 'maintenance')
                            <span class="badge bg-warning text-dark">Đang bảo dưỡng</span>
                        @elseif($device->status === 'active')
                            <span class="badge bg-success">Hoạt động</span>
                        @else
                            <span class="badge bg-secondary">{{ $device->status }}</span>
                        @endif
                    </p>
                    <p><strong>Tình trạng vật lý:</strong>
                        @if($device->condition_status === 'good')
                            <span class="badge bg-success">Tốt</span>
                        @elseif($device->condition_status === 'fair')
                            <span class="badge bg-info">Khá tốt</span>
                        @else
                            <span class="badge bg-danger">Kém</span>
                        @endif
                    </p>
                    <p><strong>Ghi chú:</strong> {{ $device->note ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Lịch sử thiết bị</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Loại</th>
                            <th>Tiêu đề</th>
                            <th>Mô tả</th>
                            <th class="text-end">Chi phí</th>
                            <th>Người thực hiện</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($device->history as $item)
                            <tr>
                                <td class="text-uppercase text-muted small">{{ $item->type ?? '' }}</td>
                                <td class="fw-bold">{{ $item->title }}</td>
                                <td class="small">{{ $item->description ?? '' }}</td>
                                <td class="text-end fw-bold">{{ $item->cost ? number_format($item->cost, 0, ',', '.') . ' đ' : '0 đ' }}</td>
                                <td>{{ $item->performed_by ?? '' }}</td>
                                <td class="text-center">
                                    @if($item->status === 'completed')
                                        <span class="badge bg-success">Hoàn thành</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted p-3">Không có dữ liệu lịch sử.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection