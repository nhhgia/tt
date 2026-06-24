@extends('master')
@section('content')
   
    <div class="col-md-9 col-lg-10 p-4">
<h2>Danh sách thiết bị: phòng {{ $de->first()?->classroom?->room_code ?? ''  }}                  
    <div class="row" id="facilitiesList">
    @foreach($de as $fac)
                         <div class="col-md-5 fs-6">
                            <div class="card fs-6">
                                <div class="card-body fs-6 mb-1" >
                                    <h5>Tên thiết bị: {{ $fac->name }}</h5> 
                                    <strong>mã thiết bị:  {{ $fac->device_code }} </strong> <br>
                                    Danh mục: {{ $fac->category->name }}<br>
                                    Series:  {{ $fac->serial_number }}<br>
                                       ngày mua: {{ $fac->purchase_date }} <br>
                                       bảo hành:{{ $fac->warranty_end}}<br>
                               Tình trạng máy:  <strong class={{ $fac->condition_status == 'good' ? 'text-success' : ($device->condition_status == 'fair' ? 'text-warning' : 'text-danger') }}>
                                {{ $fac->condition_status }}
                                </strong><br>
                                    
                                   <button type="button" onclick="openDeviceDetailPopup({{ $fac->id }})">Xem chi tiết</button>

                                    
                                </div>
                            </div>
                        </div>
      @endforeach

      <!-- Custom Device Popup Overlay -->
<div id="dev-popup-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); display: none; justify-content: center; align-items: center; z-index: 99999; font-family: sans-serif;">
    
    <!-- Popup Content Box -->
    <div style="background: #ffffff; width: 90%; max-width: 800px; max-height: 85vh; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); display: flex; flex-direction: column; overflow: hidden;">
        
        <!-- Header -->
        <div style="background: #007bff; color: #ffffff; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 600;">Chi tiết thiết bị: <span id="p-name"></span></h3>
            <span onclick="closeDeviceDetailPopup()" style="font-size: 28px; cursor: pointer; line-height: 20px; font-weight: bold;">&times;</span>
        </div>
        
        <!-- Body -->
        <div style="padding: 20px; overflow-y: auto; flex: 1; font-size: 14px; color: #333333; line-height: 1.6;">
            
            <!-- Grid Thông Tin Chung -->
            <div style="display: flex; flex-wrap: wrap; margin-bottom: 20px; gap: 20px;">
                <div style="flex: 1; min-width: 250px;">
                    <p style="margin: 6px 0;"><strong>Mã thiết bị:</strong> <span id="p-code" style="color: #dc3545; font-weight: bold;"></span></p>
                    <p style="margin: 6px 0;"><strong>Thương hiệu:</strong> <span id="p-brand"></span></p>
                    <p style="margin: 6px 0;"><strong>Model:</strong> <span id="p-model"></span></p>
                    <p style="margin: 6px 0;"><strong>Số Serial:</strong> <span id="p-serial"></span></p>
                    <p style="margin: 6px 0;"><strong>Mã QR:</strong> <span id="p-qr"></span></p>
                    <p style="margin: 6px 0;"><strong>Danh mục:</strong> <span id="p-category" style="background: #6c757d; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px;"></span></p>
                </div>
                <div style="flex: 1; min-width: 250px;">
                    <p style="margin: 6px 0;"><strong>Ngày mua:</strong> <span id="p-purchase"></span></p>
                    <p style="margin: 6px 0;"><strong>Hết hạn bảo hành:</strong> <span id="p-warranty"></span></p>
                    <p style="margin: 6px 0;"><strong>Giá trị:</strong> <span id="p-price" style="color: #28a745; font-weight: bold;"></span> VNĐ</p>
                    <p style="margin: 6px 0;"><strong>Trạng thái hoạt động:</strong> <span id="p-status"></span></p>
                    <p style="margin: 6px 0;"><strong>Tình trạng vật lý:</strong> <span id="p-condition"></span></p>
                    <p style="margin: 6px 0;"><strong>Ghi chú:</strong> <span id="p-note"></span></p>
                </div>
            </div>
            
            <!-- Mục Lịch Sử Thiết Bị -->
            <h4 style="margin: 25px 0 10px 0; padding-bottom: 8px; border-bottom: 2px solid #eeeeee; color: #495057; font-size: 16px;">Lịch sử thiết bị</h4>
            <div style="overflow-x: auto; width: 100%;">
                <table style="width: 100%; border-collapse: collapse; margin-top: 5px; min-width: 600px;">
                    <thead>
                        <tr style="background-color: #f8f9fa;">
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Loại</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Tiêu đề</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Mô tả</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: right; font-weight: 600;">Chi phí</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: left; font-weight: 600;">Người thực hiện</th>
                            <th style="border: 1px solid #dee2e6; padding: 10px; text-align: center; font-weight: 600;">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody id="p-history-table">
                        <!-- JS ghi dữ liệu -->
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div style="padding: 15px 20px; border-top: 1px solid #eeeeee; display: flex; justify-content: flex-end; background: #f8f9fa;">
            <button type="button" onclick="closeDeviceDetailPopup()" style="background: #6c757d; color: #ffffff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500;">Đóng</button>
        </div>
    </div>
</div>

                    </div>
    </div>
@endsection
<script>
    function closeDeviceDetailPopup() {
    document.getElementById('dev-popup-overlay').style.display = 'none';
}

// Bắt sự kiện click ra ngoài màn hình để đóng popup
window.addEventListener('click', function(e) {
    const overlay = document.getElementById('dev-popup-overlay');
    if (e.target === overlay) {
        closeDeviceDetailPopup();
    }
});

// Hàm mở Popup và tải dữ liệu từ API
function openDeviceDetailPopup(id) {
    const overlay = document.getElementById('dev-popup-overlay');
    const apiUrl = `http://127.0.0.1:8000/api/detail/`  + id;

    // 1. Hiển thị trạng thái đang tải dữ liệu ban đầu
    document.getElementById('p-name').textContent = 'Đang tải...';
    document.getElementById('p-history-table').innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 15px; color: #6c757d; border: 1px solid #dee2e6;">Đang tải lịch sử...</td></tr>';
    
    // Kích hoạt hiển thị block của popup overlay
    overlay.style.display = 'flex';

    // 2. Thực hiện lấy dữ liệu từ API
    fetch(apiUrl)
        .then(response => {
            if (!response.ok) throw new Error('Không thể lấy dữ liệu từ máy chủ.');
            return response.json();
        })
        .then(res => {
            if (res.success && res.data) {
                const device = res.data;

                // Nạp dữ liệu cơ bản của Device vào các thẻ HTML
                document.getElementById('p-name').textContent = device.name || 'N/A';
                document.getElementById('p-code').textContent = device.device_code || 'N/A';
                document.getElementById('p-brand').textContent = device.brand || 'N/A';
                document.getElementById('p-model').textContent = device.model || 'N/A';
                document.getElementById('p-serial').textContent = device.serial_number || 'N/A';
                document.getElementById('p-qr').textContent = device.qr_code || 'N/A';
                document.getElementById('p-purchase').textContent = device.purchase_date || 'N/A';
                document.getElementById('p-warranty').textContent = device.warranty_end || 'N/A';
                document.getElementById('p-note').textContent = device.note || 'N/A';

                // Định dạng hiển thị tiền tệ VNĐ
                document.getElementById('p-price').textContent = device.price ? parseFloat(device.price).toLocaleString('vi-VN') : '0';

                // Nạp thông tin danh mục quan hệ (category object)
                document.getElementById('p-category').textContent = device.category ? device.category.name : 'N/A';

                // Xử lý hiển thị trạng thái bằng Inline Style động (maintenance)
                if (device.status === 'maintenance') {
                    document.getElementById('p-status').innerHTML = '<span style="background: #ffc107; color: #212529; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">Đang bảo dưỡng</span>';
                } else {
                    document.getElementById('p-status').innerHTML = `<span style="background: #28a745; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">${device.status}</span>`;
                }

                // Xử lý hiển thị tình trạng vật lý (fair)
                if (device.condition_status === 'fair') {
                    document.getElementById('p-condition').innerHTML = '<span style="background: #17a2b8; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">Khá tốt</span>';
                } else {
                    document.getElementById('p-condition').innerHTML = `<span style="background: #6c757d; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">${device.condition_status}</span>`;
                }

                // 3. Render danh sách lịch sử thiết bị (history array)
                const historyTable = document.getElementById('p-history-table');
                historyTable.innerHTML = ''; // Làm sạch bảng

                if (device.history && device.history.length > 0) {
                    device.history.forEach(item => {
                        const costFormatted = item.cost ? parseFloat(item.cost).toLocaleString('vi-VN') + ' đ' : '0 đ';
                        
                        // Inline style Badge cho trạng thái của từng dòng lịch sử (completed)
                        let statusBadgeHtml = `<span style="background: #6c757d; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 11px;">${item.status}</span>`;
                        if (item.status === 'completed') {
                            statusBadgeHtml = '<span style="background: #28a745; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 500;">Hoàn thành</span>';
                        }

                        const row = `
                            <tr>
                                <td style="border: 1px solid #dee2e6; padding: 10px; font-size: 12px; text-transform: uppercase; color: #6c757d;">${item.type || ''}</td>
                                <td style="border: 1px solid #dee2e6; padding: 10px; font-weight: 600;">${item.title || ''}</td>
                                <td style="border: 1px solid #dee2e6; padding: 10px; font-size: 13px; color: #555555;">${item.description || ''}</td>
                                <td style="border: 1px solid #dee2e6; padding: 10px; text-align: right; font-weight: 600; color: #495057;">${costFormatted}</td>
                                <td style="border: 1px solid #dee2e6; padding: 10px;">${item.performed_by || ''}</td>
                                <td style="border: 1px solid #dee2e6; padding: 10px; text-align: center;">${statusBadgeHtml}</td>
                            </tr>
                        `;
                        historyTable.insertAdjacentHTML('beforeend', row);
                    });
                } else {
                    historyTable.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 15px; color: #999999; border: 1px solid #dee2e6;">Không có dữ liệu lịch sử.</td></tr>';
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