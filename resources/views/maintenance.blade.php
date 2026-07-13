<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảo trì - AssetHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f5f9 0%, #e0e5ec 100%);
            font-family: 'Public Sans', sans-serif;
            color: #566a7f;
        }
        .maintenance-card {
            max-width: 600px;
            width: 90%;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(58, 58, 130, 0.1);
            padding: 3rem 2.5rem;
            text-align: center;
        }
        .maintenance-icon {
            font-size: 4rem;
            color: #5e6dce;
            margin-bottom: 1.5rem;
        }
        .maintenance-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #384564;
            margin-bottom: 1rem;
        }
        .maintenance-content {
            font-size: 1rem;
            line-height: 1.7;
            color: #566a7f;
        }
        .countdown-box {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0 1.5rem;
        }
        .countdown-item {
            background: #f5f5f9;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            min-width: 70px;
        }
        .countdown-num {
            font-size: 1.75rem;
            font-weight: 700;
            color: #5e6dce;
            line-height: 1;
        }
        .countdown-label {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .maintenance-footer {
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\Setting::instance();
        $expiresAt = $setting->maintenance_start ? $setting->maintenance_start->addSeconds($setting->total_seconds) : null;
        $remaining = ($expiresAt && now()->lessThan($expiresAt)) ? $expiresAt->diffInSeconds(now()) : 0;
    @endphp
    <div class="maintenance-card">
        <div class="maintenance-icon">
            <i class="bx bx-wrench"></i>
        </div>
        <h1 class="maintenance-title">Hệ thống đang bảo trì</h1>
        <div class="maintenance-content">
            @if($setting->maintenance_content)
                {!! $setting->maintenance_content !!}
            @else
                <p>Chúng tôi đang thực hiện bảo trì hệ thống. Vui lòng quay lại sau.</p>
            @endif
        </div>
        @if($remaining > 0)
        <div class="countdown-box">
            <div class="countdown-item">
                <div class="countdown-num" id="cd-days">00</div>
                <div class="countdown-label">Ngày</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-num" id="cd-hours">00</div>
                <div class="countdown-label">Giờ</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-num" id="cd-minutes">00</div>
                <div class="countdown-label">Phút</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-num" id="cd-seconds">00</div>
                <div class="countdown-label">Giây</div>
            </div>
        </div>
        @endif
        <div class="maintenance-footer">
            AssetHub &copy; {{ date('Y') }}
        </div>
    </div>
    @if($remaining > 0)
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var remaining = {{ $remaining }};
        function update() {
            if (remaining <= 0) {
                window.location.href = '/';
                return;
            }
            var d = Math.floor(remaining / 86400);
            var h = Math.floor((remaining % 86400) / 3600);
            var m = Math.floor((remaining % 3600) / 60);
            var s = remaining % 60;
            document.getElementById('cd-days').textContent = String(d).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(m).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(s).padStart(2, '0');
            remaining--;
            setTimeout(update, 1000);
        }
        update();
    });
    </script>
    @endif
</body>
</html>