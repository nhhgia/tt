@extends('master')
@section('content')

    <div class="col-10 p-4">
        <?php
            $categories = $categories ?? collect();
        ?>
        <h2>{{$name->room_name}}</h2>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">
                        <strong>Danh mục</strong>
                    </div>
                    <div class="list-group list-group-flush" id="categoryList">
                        @foreach($categories as $cat)
                            @php
                                $catId = $cat->id ?? $cat['id'] ?? '';
                                $catName = $cat->name ?? $cat['name'] ?? '---';
                                $catCount = $cat->devices_count ?? $cat['devices_count'] ?? 0;
                            @endphp

                            <button type="button"
                                    class="list-group-item list-group-item-action category-item"
                                    data-id="{{ $catId }}">
                                {{ $catName }} ({{ $catCount }})
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong id="rightTitle">Danh sách thiết bị</strong>
                        <button type="button" class="btn btn-success btn-sm" onclick="openAddDevicePopup()">Thêm thiết bị</button>
                    </div>
                    <div class="card-body" id="devicesArea" style="min-height:300px;">
                        <p class="text-muted">Vui lòng chọn danh mục bất kỳ</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="add-device-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 99999;">
        <div style="background: #ffffff; width: 90%; max-width: 700px; max-height: 90vh; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
            <div style="background: #198754; color: #ffffff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 18px;">Thêm thiết bị</h3>
                <button type="button" onclick="closeAddDevicePopup()" style="background: transparent; border: none; color: #ffffff; font-size: 24px; line-height: 1; cursor: pointer;">&times;</button>
            </div>
            <form method="post" action="{{ route('devices.add') }}" style="padding: 20px; overflow-y: auto; flex: 1;">
                @csrf
                <input type="hidden" name="classroom_id" value="{{ $name->id }}">
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px;">
                    <div>
                        <label class="form-label">Mã thiết bị</label>
                        <input type="text" id="device_code" name="device_code" class="form-control" readonly required>
                    </div>
                    <div>
                        <label class="form-label">Tên thiết bị</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Danh mục</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Thương hiệu</label>
                        <input type="text" name="brand" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Model</label>
                        <input type="text" name="model" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Serial number</label>
                        <input type="text" name="serial_number" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">QR code</label>
                        <input type="text" name="qr_code" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Hạn bảo hành</label>
                        <select name="warranty_period" class="form-select" >
                            <option value="">Chọn thời hạn bảo hành</option>
                            <option value="6">6 tháng</option>
                            <option value="12">1 năm</option>
                            <option value="24">2 năm</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Giá</label>
                        <input type="number" name="price" class="form-control" required min="0" step="0.01">
                    </div>
                    <div>
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select" required>
                            <option value="">Chọn trạng thái</option>
                            <option value="available">Available</option>
                            <option value="maintenance">Maintain</option>
                            <option value="broken">Broken</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tình trạng</label>
                        <select name="condition_status" class="form-select" required>
                            <option value="">Chọn tình trạng</option>
                            <option value="good">Tốt</option>
                            <option value="fair">Lỗi nhẹ</option>
                            <option value="bad">Cần bảo trì</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                    <button type="button" class="btn btn-secondary" onclick="closeAddDevicePopup()">Hủy</button>
                    <button type="submit" class="btn btn-success">Lưu thiết bị</button>
                </div>
            </form>
        </div>
    </div>

    <div id="dev-popup-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 99999;">
        <div style="background: #ffffff; width: 90%; max-width: 900px; max-height: 90vh; overflow-y: auto; border-radius: 8px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h4 id="p-name" style="margin: 0;">Chi tiết thiết bị</h4>
                <button type="button" onclick="closeDeviceDetailPopup()" style="background: transparent; border: none; font-size: 24px; cursor: pointer;">&times;</button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                <div><strong>Tên thiết bị:</strong> <span id="p-name-2"></span></div>
                <div><strong>Thương hiệu:</strong> <span id="p-brand"></span></div>
                <div><strong>Model:</strong> <span id="p-model"></span></div>
                <div><strong>Serial:</strong> <span id="p-serial"></span></div>
                <div><strong>Ngày mua:</strong> <span id="p-purchase"></span></div>
                <div><strong>Bảo hành:</strong> <span id="p-warranty"></span></div>
                <div><strong>Giá:</strong> <span id="p-price"></span></div>
                <div><strong>Trạng thái:</strong> <span id="p-status"></span></div>
                <div><strong>Tình trạng:</strong> <span id="p-condition"></span></div>
            </div>

            <div style="margin-top: 16px;">
                <strong>Ghi chú:</strong>
                <p id="p-note" style="margin: 6px 0 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"></p>
                <button id="noteToggleBtn" type="button" onclick="toggleNote()" style="display: none; margin-top: 6px; font-size: 12px; padding: 0; font-weight: 700; font-style: italic; text-decoration: underline; background: none; border: none; color: #0d6efd; cursor: pointer;">Xem thêm</button>
            </div>

            <div style="margin-top: 16px;">
                <strong>Lịch sử bảo trì</strong>
                <table style="width: 100%; border-collapse: collapse; margin-top: 8px;">
                    <thead>
                        <tr>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: left;">Nội dung</th>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">Trạng thái</th>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: right;">Chi phí</th>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: left;">Người thực hiện</th>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: left;">Ngày tạo</th>
                            <th style="padding: 10px; border: 1px solid #dee2e6; text-align: left;">Ngày hoàn tất</th>
                        </tr>
                    </thead>
                    <tbody id="p-history-table"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="edit-device-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 99999;">
        <div style="background: #ffffff; width: 90%; max-width: 700px; max-height: 90vh; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
            <div style="background: #0d6efd; color: #ffffff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 18px;">Chỉnh sửa thiết bị</h3>
                <button type="button" onclick="closeEditDevicePopup()" style="background: transparent; border: none; color: #ffffff; font-size: 24px; line-height: 1; cursor: pointer;">&times;</button>
            </div>
            <form method="post" action="{{ route('devices.edit') }}" style="padding: 20px; overflow-y: auto; flex: 1;">
                @csrf
                <input type="hidden" name="device_id" id="edit_device_id" value="">
                <input type="hidden" name="classroom_id" id="edit_classroom_id" value="{{ $name->id }}">
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px;">
                    <div>
                        <label class="form-label">Mã thiết bị</label>
                        <input type="text" id="edit_device_code" name="device_code" class="form-control" readonly required>
                    </div>
                    <div>
                        <label class="form-label">Tên thiết bị</label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Danh mục</label>
                        <select id="edit_category_id" name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Thương hiệu</label>
                        <input type="text" id="edit_brand" name="brand" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Model</label>
                        <input type="text" id="edit_model" name="model" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Serial number</label>
                        <input type="text" id="edit_serial_number" name="serial_number" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">QR code</label>
                        <input type="text" id="edit_qr_code" name="qr_code" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Hạn bảo hành</label>
                        <select id="edit_warranty_period" name="warranty_period" class="form-select" >
                            <option value="">Chọn thời hạn bảo hành</option>
                            <option value="6">6 tháng</option>
                            <option value="12">1 năm</option>
                            <option value="24">2 năm</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Giá</label>
                        <input type="number" id="edit_price" name="price" class="form-control" required min="0" step="0.01">
                    </div>
                    <div>
                        <label class="form-label">Trạng thái</label>
                        <select id="edit_status" name="status" class="form-select" required>
                            <option value="">Chọn trạng thái</option>
                            <option value="available">Available</option>
                            <option value="maintenance">Maintain</option>
                            <option value="broken">Broken</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tình trạng</label>
                        <select id="edit_condition_status" name="condition_status" class="form-select" required>
                            <option value="">Chọn tình trạng</option>
                            <option value="good">Tốt</option>
                            <option value="fair">Lỗi nhẹ</option>
                            <option value="bad">Cần bảo trì</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                    <button type="button" class="btn btn-secondary" onclick="closeEditDevicePopup()">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập nhật thiết bị</button>
                </div>
            </form>
        </div>
    </div>

@endsection

<script>
    const devicesData = @json($de);

    function getConditionLabel(condition) {
        if (condition === 'good') return 'Tốt';
        if (condition === 'fair') return 'Lỗi nhẹ';
        if (condition === 'bad') return 'Cần bảo trì';
        return condition ? condition.charAt(0).toUpperCase() + condition.slice(1) : '';
    }

    function getStatusLabel(status) {
        const normalized = String(status || '').toLowerCase();
        if (normalized === 'available') return 'Available';
        if (normalized === 'maintain' || normalized === 'maintenance') return 'Maintain';
        if (normalized === 'broken') return 'Broken';
        return status ? status.charAt(0).toUpperCase() + status.slice(1) : '';
    }

    function getBadgeHtml(text, variant) {
        const variants = {
            available: { bg: '#198754', color: '#ffffff' },
            maintain: { bg: '#ffc107', color: '#000000' },
            maintenance: { bg: '#ffc107', color: '#000000' },
            broken: { bg: '#343a40', color: '#ffffff' },
            borrowed: { bg: '#198754', color: '#ffffff' },
            good: { bg: '#198754', color: '#ffffff' },
            fair: { bg: '#ffc107', color: '#000000' },
            bad: { bg: '#dc3545', color: '#ffffff' }
        };
        const key = String(variant || '').toLowerCase();
        const style = variants[key] || { bg: '#6c757d', color: '#ffffff' };
        return `<span style="display:inline-block;padding:0.25rem 0.6rem;font-size:0.85rem;font-weight:600;background:${style.bg};color:${style.color};border:1px solid #000;border-radius:0.35rem;">${text}</span>`;
    }

    function renderDevicesList(devices, targetEl) {
        if (!devices || devices.length === 0) {
            targetEl.innerHTML = '<p class="text-muted">Không có thiết bị cho danh mục này.</p>';
            return;
        }
        let html = '<div class="row">';
        devices.forEach(fac => {
            const condition = fac.condition_status || '';
            const status = fac.status || '';
            const conditionBadge = getBadgeHtml(getConditionLabel(condition), condition);
            const statusBadge = getBadgeHtml(getStatusLabel(status), status);

            html += `
                <div class="col-md-6 mb-3">
                    <div class="card" style="position: relative;">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                style="position: absolute; top: 12px; right: 12px; z-index: 2;"
                                onclick="openEditDevicePopup(${fac.id})">
                            Sửa thông tin
                        </button>
                        <div class="card-body pt-4">
                            <h5>${fac.name || 'Không tên'}</h5>
                            <p class="mb-1"><strong>Mã:</strong> ${fac.device_code || ''}</p>
                            <p class="mb-1"><strong>Danh mục:</strong> ${fac.category?.name || ''}</p>
                            <p class="mb-1"><strong>Serial:</strong> ${fac.serial_number || ''}</p>
                            <p class="mb-1"><strong>Ngày mua:</strong> ${fac.purchase_date || ''}</p>
                            <p class="mb-1"><strong>Bảo hành:</strong> ${fac.warranty_end || ''}</p>
                            <p class="mb-1"><strong>Trạng thái:</strong> ${statusBadge}</p>
                            <p class="mb-1"><strong>Tình trạng:</strong> ${conditionBadge}</p>
                            <button type="button" class="btn btn-sm btn-primary mt-2" onclick="openDeviceDetailPopup(${fac.id})">Xem chi tiết</button>
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        targetEl.innerHTML = html;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const catButtons = document.querySelectorAll('.category-item');
        const devicesArea = document.getElementById('devicesArea');
        const rightTitle = document.getElementById('rightTitle');

        catButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                catButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const catId = this.getAttribute('data-id');
                const catName = this.textContent.trim();
                rightTitle.textContent = `Danh sách thiết bị: ${catName}`;

                const filtered = devicesData.filter(d => {
                    const cid = d.category?.id ?? (d.category && d.category['id']);
                    return String(cid) === String(catId);
                });

                renderDevicesList(filtered, devicesArea);
            });
        });
    });

    function closeDeviceDetailPopup() {
        const overlay = document.getElementById('dev-popup-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
    }

    function closeAddDevicePopup() {
        const overlay = document.getElementById('add-device-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
    }

    function closeEditDevicePopup() {
        const overlay = document.getElementById('edit-device-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
    }

    window.addEventListener('click', function(e) {
        const overlay = document.getElementById('dev-popup-overlay');
        if (e.target === overlay) {
            closeDeviceDetailPopup();
        }
    });

    function toggleNote() {
        const noteEl = document.getElementById('p-note');
        const btn = document.getElementById('noteToggleBtn');
        if (!noteEl || !btn) return;

        const expanded = noteEl.classList.toggle('expanded');
        noteEl.style.webkitLineClamp = expanded ? 'unset' : '2';
        noteEl.style.maxHeight = expanded ? 'none' : 'calc(1.4em * 2)';
        btn.textContent = expanded ? 'Ẩn bớt' : 'Xem thêm';
    }

    function openDeviceDetailPopup(id) {
        const overlay = document.getElementById('dev-popup-overlay');
        if (!overlay) {
            console.error('Missing #dev-popup-overlay');
            return;
        }

        const requiredIds = ['p-name', 'p-name-2', 'p-brand', 'p-model', 'p-serial', 'p-purchase', 'p-warranty', 'p-price', 'p-status', 'p-condition', 'p-note', 'p-history-table', 'noteToggleBtn'];
        const missing = requiredIds.filter(id => !document.getElementById(id));
        if (missing.length) {
            console.error('Missing popup elements:', missing);
            return;
        }

        document.getElementById('p-name').textContent = 'Đang tải...';
        document.getElementById('p-name-2').textContent = 'Đang tải...';
        document.getElementById('p-brand').textContent = 'Đang tải...';
        document.getElementById('p-model').textContent = 'Đang tải...';
        document.getElementById('p-serial').textContent = 'Đang tải...';
        document.getElementById('p-purchase').textContent = 'Đang tải...';
        document.getElementById('p-warranty').textContent = 'Đang tải...';
        document.getElementById('p-price').textContent = 'Đang tải...';
        document.getElementById('p-status').innerHTML = '';
        document.getElementById('p-condition').innerHTML = '';
        document.getElementById('p-note').textContent = 'Đang tải...';
        document.getElementById('p-note').classList.remove('expanded');
        document.getElementById('p-note').style.maxHeight = 'calc(1.4em * 2)';
        document.getElementById('p-note').style.webkitLineClamp = '2';
        document.getElementById('noteToggleBtn').textContent = 'Xem thêm';
        document.getElementById('noteToggleBtn').style.display = 'none';
        document.getElementById('p-history-table').innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 15px; color: #6c757d; border: 1px solid #dee2e6;">Đang tải lịch sử...</td></tr>';

        overlay.style.display = 'flex';

        const apiUrl = `http://127.0.0.1:8000/api/detail/${id}`;

        fetch(apiUrl)
            .then(response => {
                if (!response.ok) throw new Error('Không thể lấy dữ liệu từ máy chủ.');
                return response.json();
            })
            .then(res => {
                if (res.success && res.data) {
                    const device = res.data;
                    document.getElementById('p-name').textContent = device.name || 'N/A';
                    document.getElementById('p-name-2').textContent = device.name || 'N/A';
                    document.getElementById('p-brand').textContent = device.brand || 'N/A';
                    document.getElementById('p-model').textContent = device.model || 'N/A';
                    document.getElementById('p-serial').textContent = device.serial_number || 'N/A';
                    document.getElementById('p-purchase').textContent = device.purchase_date || 'N/A';
                    document.getElementById('p-warranty').textContent = device.warranty_end || 'N/A';
                    document.getElementById('p-price').textContent = device.price ? parseFloat(device.price).toLocaleString('vi-VN') : '0';
                    document.getElementById('p-status').innerHTML = getBadgeHtml(getStatusLabel(device.status || ''), device.status || '');
                    document.getElementById('p-condition').innerHTML = getBadgeHtml(getConditionLabel(device.condition_status || ''), device.condition_status || '');

                    const noteEl = document.getElementById('p-note');
                    const noteBtn = document.getElementById('noteToggleBtn');
                    noteEl.textContent = device.note || 'N/A';
                    noteEl.classList.remove('expanded');
                    noteEl.style.maxHeight = 'calc(1.4em * 2)';
                    noteEl.style.webkitLineClamp = '2';
                    noteBtn.textContent = 'Xem thêm';
                    noteBtn.style.display = 'none';
                    if (device.note && noteEl.scrollHeight > noteEl.clientHeight + 4) {
                        noteBtn.style.display = 'inline-block';
                    }

                    const historyTable = document.getElementById('p-history-table');
                    historyTable.innerHTML = '';

                    if (device.history && device.history.length > 0) {
                        device.history.forEach(item => {
                            const costFormatted = item.cost ? parseFloat(item.cost).toLocaleString('vi-VN') + ' đ' : '0 đ';
                            const row = `
                                <tr>
                                    <td style="border: 1px solid #dee2e6; padding: 10px; font-size: 13px; color: #555;">
                                        <div class="history-desc" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                            ${item.description || ''}
                                        </div>
                                        ${item.description && item.description.length > 120 ? '<button type="button" onclick="toggleHistorySummary(this)" style="margin-top: 6px; font-size: 12px; padding: 0; font-weight: 700; font-style: italic; text-decoration: underline; background: none; border: none; color: #0d6efd; cursor: pointer;">Xem thêm</button>' : ''}
                                    </td>
                                    <td style="border: 1px solid #dee2e6; padding: 10px; text-align: center;">${item.status || ''}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 10px; text-align: right;">${costFormatted}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 10px;">${item.performed_by || ''}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 10px;">${item.created_at ? new Date(item.created_at).toLocaleDateString('vi-VN') : ''}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 10px;">${item.end_date ? new Date(item.end_date).toLocaleDateString('vi-VN') : ''}</td>
                                </tr>
                            `;
                            historyTable.insertAdjacentHTML('beforeend', row);
                        });
                    } else {
                        historyTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 15px; color: #999; border: 1px solid #dee2e6;">Không có dữ liệu lịch sử.</td></tr>';
                    }
                } else {
                    alert('Không tìm thấy dữ liệu hoặc cấu trúc JSON không đúng!');
                    closeDeviceDetailPopup();
                }
            })
            .catch(error => {
                console.error('Lỗi hệ thống:', error);
                alert('Đã xảy ra lỗi khi kết nối tới API!');
                closeDeviceDetailPopup();
            });
    }

    function openAddDevicePopup() {
        const codeInput = document.getElementById('device_code');
        if (codeInput) {
            codeInput.value = generateDeviceCode();
        }
        const overlay = document.getElementById('add-device-overlay');
        if (overlay) {
            overlay.style.display = 'flex';
        }
    }

    function generateDeviceCode() {
        return 'DEV' + String(Math.floor(100000 + Math.random() * 900000));
    }

    function getWarrantyPeriod(device) {
        if (!device.purchase_date || !device.warranty_end) return '';
        const start = new Date(device.purchase_date);
        const end = new Date(device.warranty_end);
        if (isNaN(start) || isNaN(end) || end <= start) return '';
        const months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
        return [6, 12, 24].includes(months) ? String(months) : '';
    }

    function openEditDevicePopup(id) {
        const device = devicesData.find(d => String(d.id) === String(id));
        if (!device) {
            alert('Không tìm thấy thiết bị.');
            return;
        }

        const overlay = document.getElementById('edit-device-overlay');
        if (!overlay) {
            console.error('Missing #edit-device-overlay');
            return;
        }

        document.getElementById('edit_device_id').value = device.id || '';
        document.getElementById('edit_classroom_id').value = device.classroom_id || device.classroom?.id || '';
        document.getElementById('edit_device_code').value = device.device_code || '';
        document.getElementById('edit_name').value = device.name || '';
        document.getElementById('edit_category_id').value = device.category?.id || '';
        document.getElementById('edit_brand').value = device.brand || '';
        document.getElementById('edit_model').value = device.model || '';
        document.getElementById('edit_serial_number').value = device.serial_number || '';
        document.getElementById('edit_qr_code').value = device.qr_code || '';
        document.getElementById('edit_price').value = device.price ?? '';
        document.getElementById('edit_status').value = device.status || '';
        document.getElementById('edit_condition_status').value = device.condition_status || '';
        document.getElementById('edit_warranty_period').value = getWarrantyPeriod(device);

        overlay.style.display = 'flex';
    }

    function generateDeviceCode() {
        return 'DEV' + String(Math.floor(100000 + Math.random() * 900000));
    }
</script>