<!DOCTYPE html>
<html lang="vi" class="layout-menu-fixed" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title') - AssetHub</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('vendor-style')
    @yield('page-style')
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <x-sidebar />
            <div class="layout-page">
                <div class="content-wrapper">
                    <x-navbar />
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
            <div class="layout-overlay layout-menu-toggle"></div>
            <div class="drag-target"></div>
        </div>
    </div>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <div class="toast-container" style="position:fixed; top:1.5rem; left:50%; transform:translateX(-50%); z-index:9999;" id="toastContainer">
        <div id="appToast" class="toast border-0" role="alert" style="display:none;">
            <div class="d-flex">
                <div class="toast-body" id="toastBody"></div>
            </div>
            <div class="progress toast-progress">
                <div class="progress-bar" id="toastBar" style="width:100%;"></div>
            </div>
        </div>
    </div>

    @if(session('success') || session('activate_maintenance'))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.getElementById('appToast');
        var bar = document.getElementById('toastBar');
        var body = document.getElementById('toastBody');
        var toast;

        @if(session('activate_maintenance'))
            el.className = 'toast toast-warning border-0';
            el.style.display = '';
            body.innerHTML = '<i class="bx bx-wrench me-2"></i> Bảo trì đã được kích hoạt! Chuyển trang sau <strong id="countdown-sec">5</strong>s...';
            bar.style.transitionDuration = '5500ms';
            toast = new bootstrap.Toast(el, { delay: 5500 });

            el.addEventListener('shown.bs.toast', function() {
                requestAnimationFrame(function() { bar.style.width = '0%'; });
            });

            var count = 5;
            var timer = setInterval(function() {
                count--;
                if (count <= 0) {
                    clearInterval(timer);
                    window.location.href = '{{ route("maintenance") }}';
                } else {
                    document.getElementById('countdown-sec').textContent = count;
                }
            }, 1000);

            toast.show();
        @else
            el.className = 'toast toast-success border-0';
            el.style.display = '';
            body.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> {{ session("success") }}';
            bar.style.transitionDuration = '1000ms';
            toast = new bootstrap.Toast(el, { delay: 1000 });

            el.addEventListener('shown.bs.toast', function() {
                requestAnimationFrame(function() { bar.style.width = '0%'; });
            });

            var remaining = 1000, start;
            el.addEventListener('mouseenter', function() {
                toast.hide();
                var elapsed = Date.now() - start;
                remaining = Math.max(remaining - elapsed, 0);
                bar.style.transitionDuration = '0ms';
                bar.style.width = (remaining / 1000 * 100) + '%';
            });
            el.addEventListener('mouseleave', function() {
                start = Date.now();
                bar.style.transitionDuration = remaining + 'ms';
                bar.style.width = '0%';
                toast.show();
            });

            start = Date.now();
            toast.show();
        @endif
    });
    </script>
    @endif
    <div id="contextMenu" class="context-menu" style="display:none;">
        <a id="ctx-edit" class="context-menu-item" href="#">
            <i class="bx bx-edit me-2"></i> Thay đổi thông tin
        </a>
        <form id="ctx-delete-form" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="context-menu-item context-menu-item--danger">
                <i class="bx bx-trash me-2"></i> Xóa
            </button>
        </form>
    </div>
</body>
</html>
