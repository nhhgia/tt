@extends('master')
@section('content')

    <div class="col-10 p-4">
        <?php
            $categories = $categories ?? ($de->map->category->unique('id')->values());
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
                            <button type="button" class="list-group-item list-group-item-action category-item" data-id="{{ $cat->id ?? $cat['id'] ?? '' }}">
                                {{ $cat->name ?? $cat['name'] ?? '---' }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <strong id="rightTitle">Danh sách thiết bị</strong>
                    </div>
                    <div class="card-body" id="devicesArea" style="min-height:300px;">
                        <p class="text-muted">Vui lòng chọn danh mục bất kỳ</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="dev-popup-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 99999; font-family: sans-serif;">
        <div style="background: #ffffff; width: 90%; max-width: 800px; max-height: 85vh; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); display: flex; flex-direction: column; overflow: hidden;">
            <div style="background: #007bff; color: #ffffff; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600;">Chi tiết thiết bị: <span id="p-name"></span></h3>
                <span onclick="closeDeviceDetailPopup()" style="font-size: 28px; cursor: pointer; line-height: 20px; font-weight: bold;">&times;</span>
            </div>

            <div style="padding: 20px; overflow-y: auto; flex: 1; font-size: 14px; color: #333333; line-height: 1.6;">
                <div style="display: flex; flex-wrap: wrap; margin-bottom: 20px; gap: 20px;">
                    <div style="flex: 1; min-width: 250px;">
                        <p style="margin: 6px 0;"><strong>Tên:</strong> <span id="p-name-2"></span></p>
                        <p style="margin: 6px 0;"><strong>Thương hiệu:</strong> <span id="p-brand"></span></p>
                        <p style="margin: 6px 0;"><strong>Model:</strong> <span id="p-model"></span></p>
                        <p style="margin: 6px 0;"><strong>Số serial:</strong> <span id="p-serial"></span></p>
                        <p style="margin: 6px 0;"><strong>Ngày mua:</strong> <span id="p-purchase"></span></p>
                    </div>

                    <div style="flex: 1; min-width: 250px;">
                        <p style="margin: 6px 0;"><strong>Hạn bảo hành:</strong> <span id="p-warranty"></span></p>
                        <p style="margin: 6px 0;"><strong>Giá:</strong> <span id="p-price" style="color: #28a745; font-weight: bold;"></span> VNĐ</p>
                        <p style="margin: 6px 0;"><strong>Trạng thái:</strong> <span id="p-status"></span></p>
                        <p style="margin: 6px 0;"><strong>Tình trạng:</strong> <span id="p-condition"></span></p>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <strong>Ghi chú:</strong>
                    <div id="p-note" style="margin-top: 8px; padding: 12px 14px; background: #f8f9fa; border-radius: 6px; color: #333; line-height: 1.4; max-height: calc(1.4em * 2); overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"></div>
                    <button id="noteToggleBtn" type="button" onclick="toggleNote()" style="margin-top: 10px; display: none; background: none; border: none; color: #007bff; cursor: pointer; padding: 0;">Xem thêm</button>
                </div>

                <h4 style="margin: 25px 0 10px 0; padding-bottom: 8px; border-bottom: 2px solid #eeeeee; color: #495057; font-size: 16px;">Lịch sử thiết bị</h4>
                <div style="overflow-x: auto; width: 100%;">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 5px; min-width: 700px;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Mô tả</th>
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Trạng thái</th>
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: right; font-weight: 600;">Chi phí</th>
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Người thực hiện</th>
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Ngày tạo</th>
                                <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Ngày kết thúc</th>
                            </tr>
                        </thead>
                        <tbody id="p-history-table">
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="padding: 15px 20px; border-top: 1px solid #eeeeee; display: flex; justify-content: flex-end; background: #f8f9fa;">
                <button type="button" onclick="closeDeviceDetailPopup()" style="background: #6c757d; color: #ffffff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500;">Đóng</button>
            </div>
        </div>
    </div>

@endsection

<script>
    const devicesData = @json($de);

    function renderDevicesList(devices, targetEl) {
        if (!devices || devices.length === 0) {
            targetEl.innerHTML = '<p class="text-muted">Không có thiết bị cho danh mục này.</p>';
            return;
        }
        let html = '<div class="row">';
        devices.forEach(fac => {
            const condition = fac.condition_status || '';
            const conditionClass = condition === 'good' ? 'text-success' : (condition === 'fair' ? 'text-warning' : 'text-danger');
            html += `
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5>${fac.name || 'Không tên'}</h5>
                            <p class="mb-1"><strong>Mã:</strong> ${fac.device_code || ''}</p>
                            <p class="mb-1"><strong>Danh mục:</strong> ${fac.category?.name || ''}</p>
                            <p class="mb-1"><strong>Serial:</strong> ${fac.serial_number || ''}</p>
                            <p class="mb-1"><strong>Ngày mua:</strong> ${fac.purchase_date || ''}</p>
                            <p class="mb-1"><strong>Bảo hành:</strong> ${fac.warranty_end || ''}</p>
                            <p class="mb-1"><strong>Tình trạng:</strong> <span class="${conditionClass}">${condition}</span></p>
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
        document.getElementById('dev-popup-overlay').style.display = 'none';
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
        const expanded = noteEl.classList.toggle('expanded');
        noteEl.style.webkitLineClamp = expanded ? 'unset' : '2';
        noteEl.style.maxHeight = expanded ? 'none' : 'calc(1.4em * 2)';
        btn.textContent = expanded ? 'Ẩn bớt' : 'Xem thêm';
    }

    function openDeviceDetailPopup(id) {
        const overlay = document.getElementById('dev-popup-overlay');
        const apiUrl = `http://127.0.0.1:8000/api/detail/${id}`;

        document.getElementById('p-name').textContent = 'Đang tải...';
        document.getElementById('p-name-2').textContent = 'Đang tải...';
        document.getElementById('p-history-table').innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 15px; color: #6c757d; border: 1px solid #dee2e6;">Đang tải lịch sử...</td></tr>';
        overlay.style.display = 'flex';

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
                    document.getElementById('p-status').textContent = device.status || 'N/A';
                    document.getElementById('p-condition').textContent = device.condition_status || 'N/A';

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
                                    <td style="border: 1px solid #dee2e6; padding: 10px; font-size: 13px; color: #555;">${item.description || ''}</td>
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
</script>