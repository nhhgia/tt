@extends('master')
@section('title', 'Cài đặt Hệ thống')

@section('content')
<div class="col-12 p-4">
    <x-validation-errors />

    @if($setting->maintenance_active)
        @php
            $expiresAt = $setting->maintenance_start->addSeconds($setting->total_seconds);
            $remaining = max(0, $expiresAt->diffInSeconds(now()));
        @endphp
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
            <div>
                <strong>Bảo trì đang bật!</strong>
                <span id="countdown-text"></span>
            </div>
            <form action="{{ route('settings.deactivate') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Tắt bảo trì</button>
            </form>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var remaining = {{ $remaining }};
            var countdownEl = document.getElementById('countdown-text');
            function updateCountdown() {
                if (remaining <= 0) {
                    countdownEl.textContent = ' — Đã hết giờ.';
                    return;
                }
                var d = Math.floor(remaining / 86400);
                var h = Math.floor((remaining % 86400) / 3600);
                var m = Math.floor((remaining % 3600) / 60);
                var s = remaining % 60;
                var parts = [];
                if (d > 0) parts.push(d + ' ngày');
                if (h > 0) parts.push(h + ' giờ');
                if (m > 0) parts.push(m + ' phút');
                if (s > 0 || parts.length === 0) parts.push(s + ' giây');
                countdownEl.textContent = ' — Còn lại ' + parts.join(' ') + '.';
                remaining--;
                setTimeout(updateCountdown, 1000);
            }
            updateCountdown();
        });
        </script>
    @else
        <div class="alert alert-secondary mb-4">
            Bảo trì đang <strong>tắt</strong>.
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Nội dung Bảo trì</h5>
        </div>
        <div class="card-body">
            <div class="mb-2">
                <label class="form-label fw-bold">Nội dung Bảo trì</label>
                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadTemplate('planned')">
                        <i class="bx bx-calendar me-1"></i> Bảo trì định kỳ
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadTemplate('emergency')">
                        <i class="bx bx-error me-1"></i> Sự cố khẩn cấp
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadTemplate('upgrade')">
                        <i class="bx bx-upgrade me-1"></i> Nâng cấp hệ thống
                    </button>
                </div>
            </div>
            <div id="quill-editor" style="min-height: 200px;">{!! $setting->maintenance_content !!}</div>

            <div class="row mt-4 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Thời gian bảo trì</label>
                    <div class="d-flex gap-2 align-items-center">
                        <select id="duration-unit" class="form-select" style="width: 120px;">
                            <option value="hour" {{ $setting->maintenance_duration_unit === 'hour' ? 'selected' : '' }}>Giờ</option>
                            <option value="minute" {{ $setting->maintenance_duration_unit === 'minute' ? 'selected' : '' }}>Phút</option>
                            <option value="second" {{ $setting->maintenance_duration_unit === 'second' ? 'selected' : '' }}>Giây</option>
                        </select>
                        <input type="number" id="duration-value"
                               class="form-control" style="width: 100px;"
                               value="{{ $setting->maintenance_duration_value }}" min="1">
                        <span class="text-muted" id="duration-preview"></span>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    @if(!$setting->maintenance_active)
                        <form action="{{ route('settings.activate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="maintenance_content" id="maintenance_content">
                            <input type="hidden" name="maintenance_duration_value" id="hidden_duration_value">
                            <input type="hidden" name="maintenance_duration_unit" id="hidden_duration_unit">
                            <button type="submit" class="btn btn-warning" onclick="syncActivateFields()">
                                <i class="bx bx-power-off me-1"></i> Kích hoạt bảo trì
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Nhập nội dung bảo trì...',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ color: [] }, { background: [] }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ align: [] }],
                ['link'],
                ['clean']
            ]
        }
    });

    var templates = {
        planned: '<h2 style="text-align: center;">Bảo trì hệ thống định kỳ</h2><p style="text-align: center;">Kính gửi quý người dùng,</p><p style="text-align: center;">Hệ thống <strong>AssetHub</strong> sẽ tiến hành bảo trì định kỳ để nâng cao hiệu suất và ổn định.</p><ul><li><strong>Thời gian:</strong> Đang được cập nhật</li><li><strong>Phạm vi:</strong> Toàn bộ hệ thống</li><li><strong>Tác động:</strong> Người dùng không thể truy cập trong thời gian bảo trì</li></ul><p style="text-align: center;">Xin lỗi vì sự bất tiện này. Cảm ơn sự thông cảm của quý vị!</p>',
        emergency: '<h2 style="text-align: center; color: #ef4444;">Bảo trì khẩn cấp</h2><p style="text-align: center;">Kính gửi quý người dùng,</p><p style="text-align: center;">Hệ thống đang gặp sự cố và cần được <strong>bảo trì khẩn cấp</strong> để khắc phục.</p><ul><li><strong>Trạng thái:</strong> Đang xử lý sự cố</li><li><strong>Tác động:</strong> Toàn bộ dịch vụ tạm ngừng hoạt động</li></ul><p style="text-align: center;">Chúng tôi đang nỗ lực khắc phục sớm nhất có thể. Trân trọng!</p>',
        upgrade: '<h2 style="text-align: center;">Nâng cấp hệ thống</h2><p style="text-align: center;">Kính gửi quý người dùng,</p><p style="text-align: center;">Để đem đến trải nghiệm tốt hơn, <strong>AssetHub</strong> sẽ tiến hành nâng cấp hệ thống.</p><ul><li><strong>Nội dung nâng cấp:</strong> Cải thiện hiệu suất và giao diện</li><li><strong>Thời gian dự kiến:</strong> Đang cập nhật</li><li><strong>Tác động:</strong> Một số tính năng có thể bị gián đoạn</li></ul><p style="text-align: center;">Cảm ơn quý vị đã đồng hành cùng chúng tôi!</p>'
    };

    window.loadTemplate = function(key) {
        quill.root.innerHTML = templates[key];
    };

    window.syncActivateFields = function() {
        document.getElementById('maintenance_content').value = quill.root.innerHTML;
        document.getElementById('hidden_duration_value').value = document.getElementById('duration-value').value;
        document.getElementById('hidden_duration_unit').value = document.getElementById('duration-unit').value;
    };

    var unitSelect = document.getElementById('duration-unit');
    var valueInput = document.getElementById('duration-value');
    var preview = document.getElementById('duration-preview');

    var unitSeconds = { hour: 3600, minute: 60, second: 1 };
    var unitMax = { hour: 24, minute: 1440, second: 86400 };

    function formatDuration(totalSeconds) {
        if (totalSeconds <= 0) return '0 giây';
        var d = Math.floor(totalSeconds / 86400);
        var h = Math.floor((totalSeconds % 86400) / 3600);
        var m = Math.floor((totalSeconds % 3600) / 60);
        var s = totalSeconds % 60;
        var parts = [];
        if (d > 0) parts.push(d + ' ngày');
        if (h > 0) parts.push(h + ' giờ');
        if (m > 0) parts.push(m + ' phút');
        if (s > 0 || parts.length === 0) parts.push(s + ' giây');
        return parts.join(' ');
    }

    function updatePreview() {
        var val = parseInt(valueInput.value) || 0;
        var unit = unitSelect.value;
        var max = unitMax[unit];
        if (max && val > max) {
            valueInput.value = max;
            val = max;
        }
        var totalSeconds = val * unitSeconds[unit];
        preview.textContent = '= ' + formatDuration(totalSeconds);
    }

    unitSelect.addEventListener('change', updatePreview);
    valueInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endsection