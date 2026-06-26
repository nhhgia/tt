@extends('master')
@section('title', 'Chi tiết thiết bị: ' . $device->name)
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="page-heading mb-0">Chi tiết thiết bị: {{ $device->name }}</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('devices.edit', $device->id) }}?return_url={{ url()->full() }}" class="btn-custom btn-custom-sm" style="background-color: #f59e0b; color: white;">
                    <i class="bi bi-pencil"></i> Sửa thiết bị
                </a>
                <a href="{{ route('room.show', $device->classroom_id) }}" class="btn-custom btn-custom-secondary btn-custom-sm">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <x-card header="Thông tin chung">
                    <div class="detail-item">
                        <strong>Mã thiết bị</strong>
                        <span>{{ $device->device_code }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Tên thiết bị</strong>
                        <span>{{ $device->name }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Danh mục</strong>
                        <span>{{ $device->category->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Thương hiệu</strong>
                        <span>{{ $device->brand }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Model</strong>
                        <span>{{ $device->model }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Số Serial</strong>
                        <span>{{ $device->serial_number }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Mã QR</strong>
                        <span>{{ $device->qr_code ?? 'N/A' }}</span>
                    </div>
                </x-card>
            </div>

            <div class="col-md-6">
                <x-card header="Vị trí & Trạng thái">
                    <div class="detail-item">
                        <strong>Phòng học</strong>
                        <span>{{ $device->classroom->room_name ?? 'N/A' }} ({{ $device->classroom->room_code ?? '' }})</span>
                    </div>
                    <div class="detail-item">
                        <strong>Cơ sở</strong>
                        <span>{{ $device->classroom->facility->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Chi nhánh</strong>
                        <span>{{ $device->classroom->facility->branch->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Trạng thái hoạt động</strong>
                        @php
                            $statusMap = [
                                'available' => 'success',
                                'borrowed' => 'borrowed',
                                'maintenance' => 'maintenance',
                                'broken' => 'broken',
                            ];
                        @endphp
                        <x-badge :type="$statusMap[$device->status] ?? 'default'" :text="$device->status" />
                    </div>
                    <div class="detail-item">
                        <strong>Tình trạng vật lý</strong>
                        <x-badge :type="$device->condition_status" :text="$device->condition_status" />
                    </div>
                    <div class="detail-item">
                        <strong>Ghi chú</strong>
                        <span>{{ $device->note ?? 'Không có' }}</span>
                    </div>
                </x-card>
            </div>

            <div class="col-md-6">
                <x-card header="Thông tin mua hàng">
                    <div class="detail-item">
                        <strong>Ngày mua</strong>
                        <span>{{ $device->purchase_date ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Bảo hành đến</strong>
                        <span>{{ $device->warranty_end ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Giá trị</strong>
                        <span>{{ $device->price ? number_format($device->price, 0, ',', '.') . ' VNĐ' : 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Ngày tạo</strong>
                        <span>{{ $device->created_at ? $device->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <strong>Cập nhật lần cuối</strong>
                        <span>{{ $device->updated_at ? $device->updated_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                </x-card>
            </div>

            {{-- Thông số kỹ thuật theo phân loại --}}
            @if($device->specifications)
            <div class="col-12">
                <x-card header="Thông số kỹ thuật">
                    <div class="row g-2">
                        @foreach($device->specifications as $key => $value)
                            <div class="col-md-4 col-sm-6">
                                <div class="detail-item">
                                    <strong>{{ $key }}</strong>
                                    <span>{{ $value }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            </div>
            @endif
        </div>

        {{-- Lịch sử thiết bị --}}
        <div class="mt-4">
            <h4 style="margin-bottom: 16px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0; color: #1e293b;">
                Lịch sử thiết bị
            </h4>
            <div style="overflow-x: auto;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Loại</th>
                            <th>Tiêu đề</th>
                            <th>Mô tả</th>
                            <th style="text-align: right;">Chi phí</th>
                            <th>Người thực hiện</th>
                            <th style="text-align: center;">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($device->history as $item)
                            <tr>
                                <td>{{ $item->type }}</td>
                                <td style="font-weight: 600;">{{ $item->title }}</td>
                                <td>{{ $item->description }}</td>
                                <td style="text-align: right;">{{ $item->cost ? number_format($item->cost, 0, ',', '.') . ' đ' : '0 đ' }}</td>
                                <td>{{ $item->performed_by }}</td>
                                <td style="text-align: center;">
                                    <x-badge :type="$item->status === 'completed' ? 'completed' : 'in_progress'" :text="$item->status === 'completed' ? 'Hoàn thành' : 'Đang thực hiện'" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 15px; color: #64748b;">Không có dữ liệu lịch sử.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection