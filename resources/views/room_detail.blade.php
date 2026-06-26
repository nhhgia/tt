@extends('master')
@section('title', 'Phòng ' . $r->room_name)
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <x-breadcrumb :items="[
            ['label' => 'Chi nhánh' . ($r->facility->branch ? ' (' . $r->facility->branch->name . ')' : ''), 'url' => url('/')],
            ['label' => 'Cơ sở (' . $r->facility->name . ')', 'url' => route('facility.index', ['branch_id' => $r->facility->branch_id])],
            ['label' => $r->room_name],
        ]" />

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="page-heading mb-0">{{ $r->room_name }}</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('devices.index', ['classroom_id' => $r->id]) }}" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-pc-display"></i> Quản lý thiết bị
                </a>
                <a href="{{ route('room.index', ['school_id' => $r->school_id]) }}" class="btn-custom btn-custom-secondary btn-custom-sm">
                    <i class="bi bi-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        {{-- Thông tin phòng --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <x-card header="Thông tin phòng">
                    <div class="detail-item"><strong>Mã phòng</strong><span>{{ $r->room_code }}</span></div>
                    <div class="detail-item"><strong>Tên phòng</strong><span>{{ $r->room_name }}</span></div>
                    <div class="detail-item"><strong>Tầng</strong><span>{{ $r->floor }}</span></div>
                    <div class="detail-item"><strong>Cơ sở</strong><span>{{ $r->facility->name }}</span></div>
                </x-card>
            </div>
            <div class="col-md-4">
                <x-card header="Thống kê thiết bị">
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge-custom badge-good">Tổng: {{ $r->devices_count }}</span>
                        <span class="badge-custom badge-available">SD: {{ $r->devices_available_count }}</span>
                        <span class="badge-custom badge-borrowed">Mượn: {{ $r->devices_borrowed_count }}</span>
                        <span class="badge-custom badge-maintenance">BD: {{ $r->devices_maintenance_count }}</span>
                        <span class="badge-custom badge-broken">Hỏng: {{ $r->devices_broken_count }}</span>
                        <span class="badge-custom badge-good">Tốt: {{ $r->devices_good_count }}</span>
                    </div>
                </x-card>
            </div>
            <div class="col-md-4">
                <x-card header="Ngày tạo">
                    <div class="detail-item"><strong>Tạo lúc</strong><span>{{ $r->created_at ? $r->created_at->format('d/m/Y H:i') : 'N/A' }}</span></div>
                    <div class="detail-item"><strong>Cập nhật</strong><span>{{ $r->updated_at ? $r->updated_at->format('d/m/Y H:i') : 'N/A' }}</span></div>
                </x-card>
            </div>
        </div>

        {{-- Thiết bị theo danh mục --}}
        <h4 class="mt-4 mb-3" style="color: var(--color-dark);">Thiết bị trong phòng</h4>
        @forelse($devicesByCategory as $categoryName => $devices)
            <div class="mb-3">
                <h5 style="color: var(--color-primary); font-size: 1rem; font-weight: 600; margin-bottom: 8px;">
                    {{ $categoryName }}
                    <span class="badge-custom badge-good" style="font-size: 0.7rem;">{{ $devices->count() }} TB</span>
                </h5>
                <div class="row g-2">
                    @foreach($devices as $dvc)
                        <div class="col-md-4 col-sm-6">
                            <div class="card-custom p-2" style="display: flex; align-items: center; gap: 8px;">
                                <div>
                                    <strong style="font-size: 0.85rem;">{{ $dvc->name }}</strong>
                                    <div style="font-size: 0.75rem; color: var(--color-secondary);">
                                        Mã: {{ $dvc->device_code }}
                                        <x-badge :type="$dvc->condition_status" :text="''" />
                                        <x-badge :type="$dvc->status == 'available' ? 'success' : ($dvc->status == 'borrowed' ? 'borrowed' : ($dvc->status == 'maintenance' ? 'maintenance' : 'broken'))" :text="$dvc->status" />
                                    </div>
                                </div>
                                <a href="{{ route('devices.show', $dvc->id) }}" class="btn-custom btn-custom-primary btn-custom-sm" style="margin-left: auto; flex-shrink: 0; font-size: 0.7rem; padding: 3px 8px;">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-muted">Phòng chưa có thiết bị nào.</p>
        @endforelse

        {{-- Vật phẩm/linh kiện trong phòng --}}
        <h4 class="mt-4 mb-3" style="color: var(--color-dark);">Vật phẩm & Linh kiện trong phòng</h4>
        
        <form method="POST" action="{{ route('room.items.add', $r->id) }}" class="row g-2 mb-3 p-3 bg-white rounded border">
            @csrf
            <div class="col-md-3">
                <select name="type" class="form-control" required>
                    <option value="">-- Loại --</option>
                    <option value="cable">Dây cáp</option>
                    <option value="network">Thiết bị mạng</option>
                    <option value="component">Linh kiện</option>
                    <option value="furniture">Nội thất</option>
                    <option value="accessory">Phụ kiện</option>
                    <option value="other">Khác</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Tên vật phẩm (dây nguồn, bàn, ghế...)" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="quantity" class="form-control" placeholder="SL" min="1" value="1" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm w-100"><i class="bi bi-plus-lg"></i> Thêm</button>
            </div>
        </form>

        @php
            $typeLabels = [
                'cable' => '🔌 Dây cáp',
                'network' => '📡 Thiết bị mạng',
                'component' => '🔧 Linh kiện',
                'furniture' => '🪑 Nội thất',
                'accessory' => '🎯 Phụ kiện',
                'other' => '📦 Khác',
            ];
        @endphp

        @forelse($itemsByType as $type => $items)
            <h5 style="font-size: 0.9rem; font-weight: 600; margin-top: 12px; color: var(--color-dark);">
                {{ $typeLabels[$type] ?? $type }} ({{ $items->sum('quantity') }})
            </h5>
            <div class="row g-2 mb-2">
                @foreach($items as $item)
                    <div class="col-md-3 col-sm-4">
                        <div class="card-custom p-2" style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="font-size: 0.85rem;">{{ $item->name }}</strong>
                                <span class="badge-custom badge-good" style="font-size: 0.7rem;">x{{ $item->quantity }}</span>
                                @if($item->description)
                                    <div style="font-size: 0.75rem; color: var(--color-secondary);">{{ $item->description }}</div>
                                @endif
                            </div>
                            <form action="{{ route('room.items.delete', $item->id) }}" method="POST" onsubmit="return confirm('Xóa {{ $item->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-custom btn-custom-sm" style="background: none; color: var(--color-danger); padding: 2px 6px; font-size: 0.8rem;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <p class="text-muted">Chưa có vật phẩm nào trong phòng.</p>
        @endforelse
    </div>
@endsection