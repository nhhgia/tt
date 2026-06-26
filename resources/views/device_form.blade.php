@extends('master')
@section('title', isset($device) ? 'Sửa thiết bị' : 'Thêm thiết bị')
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <h2 class="page-heading">{{ isset($device) ? 'Sửa thiết bị' : 'Thêm thiết bị' }}</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ isset($device) ? route('devices.update', $device->id) : route('devices.store') }}" method="POST" class="mt-3">
            @csrf
            @if(isset($device)) @method('PUT') @endif
            @if(isset($returnUrl))
                <input type="hidden" name="return_url" value="{{ $returnUrl }}">
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Mã thiết bị <span class="text-danger">*</span></label>
                    <input type="text" name="device_code" class="form-control" value="{{ old('device_code', $device->device_code ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tên thiết bị <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $device->name ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phòng học <span class="text-danger">*</span></label>
                    <select name="classroom_id" class="form-control" required>
                        <option value="">-- Chọn phòng --</option>
                        @foreach($classrooms as $room)
                            <option value="{{ $room->id }}" {{ old('classroom_id', $device->classroom_id ?? '') == $room->id ? 'selected' : '' }}>{{ $room->room_name }} ({{ $room->room_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $device->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Thương hiệu <span class="text-danger">*</span></label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand', $device->brand ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Model <span class="text-danger">*</span></label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $device->model ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Số Serial <span class="text-danger">*</span></label>
                    <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $device->serial_number ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mã QR</label>
                    <input type="text" name="qr_code" class="form-control" value="{{ old('qr_code', $device->qr_code ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ngày mua</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $device->purchase_date ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bảo hành đến</label>
                    <input type="date" name="warranty_end" class="form-control" value="{{ old('warranty_end', $device->warranty_end ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Giá trị</label>
                    <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $device->price ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="available" {{ old('status', $device->status ?? '') == 'available' ? 'selected' : '' }}>Khả dụng</option>
                        <option value="borrowed" {{ old('status', $device->status ?? '') == 'borrowed' ? 'selected' : '' }}>Đang mượn</option>
                        <option value="maintenance" {{ old('status', $device->status ?? '') == 'maintenance' ? 'selected' : '' }}>Bảo dưỡng</option>
                        <option value="broken" {{ old('status', $device->status ?? '') == 'broken' ? 'selected' : '' }}>Hỏng</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tình trạng <span class="text-danger">*</span></label>
                    <select name="condition_status" class="form-control" required>
                        <option value="good" {{ old('condition_status', $device->condition_status ?? '') == 'good' ? 'selected' : '' }}>Tốt</option>
                        <option value="fair" {{ old('condition_status', $device->condition_status ?? '') == 'fair' ? 'selected' : '' }}>Khá</option>
                        <option value="bad" {{ old('condition_status', $device->condition_status ?? '') == 'bad' ? 'selected' : '' }}>Kém</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="note" class="form-control" rows="2">{{ old('note', $device->note ?? '') }}</textarea>
                </div>
            </div>

            {{-- Thông số kỹ thuật (JSON) --}}
            <div class="mt-4">
                <h5 style="font-size: 1rem; font-weight: 600; margin-bottom: 12px;">Thông số kỹ thuật</h5>
                <div id="specs-container">
                    @php
                        $specs = old('spec_keys', $device->specifications ?? []);
                        $keys = is_array($specs) ? array_keys($specs) : [];
                        $vals = is_array($specs) ? array_values($specs) : [];
                    @endphp
                    @forelse($keys as $i => $key)
                        <div class="row g-2 mb-2 spec-row">
                            <div class="col-md-5">
                                <input type="text" name="spec_keys[]" class="form-control" placeholder="Tên (VD: CPU)" value="{{ $key }}">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="spec_vals[]" class="form-control" placeholder="Giá trị (VD: Intel i7)" value="{{ $vals[$i] ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn-custom btn-custom-sm w-100" style="background-color: #ef4444; color: white;" onclick="this.closest('.spec-row').remove()">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="row g-2 mb-2 spec-row">
                            <div class="col-md-5">
                                <input type="text" name="spec_keys[]" class="form-control" placeholder="Tên (VD: CPU)">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="spec_vals[]" class="form-control" placeholder="Giá trị (VD: Intel i7)">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn-custom btn-custom-sm w-100" style="background-color: #ef4444; color: white;" onclick="this.closest('.spec-row').remove()">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforelse
                </div>
                <button type="button" class="btn-custom btn-custom-primary btn-custom-sm mt-1" onclick="addSpecRow()">
                    <i class="bi bi-plus-lg"></i> Thêm thông số
                </button>
            </div>

            <script>
            function addSpecRow() {
                const container = document.getElementById('specs-container');
                const row = document.createElement('div');
                row.className = 'row g-2 mb-2 spec-row';
                row.innerHTML = `
                    <div class="col-md-5">
                        <input type="text" name="spec_keys[]" class="form-control" placeholder="Tên (VD: CPU)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="spec_vals[]" class="form-control" placeholder="Giá trị (VD: Intel i7)">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn-custom btn-custom-sm w-100" style="background-color: #ef4444; color: white;" onclick="this.closest('.spec-row').remove()">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;
                container.appendChild(row);
            }
            </script>

            <div class="mt-4">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> {{ isset($device) ? 'Cập nhật' : 'Thêm mới' }}
                </button>
                <a href="{{ $returnUrl ?? route('devices.index') }}" class="btn-custom btn-custom-secondary">Hủy</a>
            </div>
        </form>
    </div>
@endsection