{{-- Toast Notification Component --}}
{{-- Hiển thị thông báo từ session flash --}}
@props(['id' => 'global-toast'])

@if(session('success') || session('error'))
<div id="{{ $id }}" class="toast-custom {{ session('success') ? 'toast-success' : 'toast-error' }}">
    <div class="toast-custom-body">
        <i class="bi {{ session('success') ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
        <span>{{ session('success') ?? session('error') }}</span>
        <i class="bi bi-x-lg" style="margin-left: auto; cursor: pointer; font-size: 0.875rem; opacity: 0.7;"></i>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toast = document.getElementById('{{ $id }}');
        if (toast) {
            let hideTimer;
            const closeToast = () => {
                if (!toast.classList.contains('toast-hide')) {
                    toast.classList.remove('toast-show');
                    toast.classList.add('toast-hide');
                    clearTimeout(hideTimer);
                    setTimeout(() => toast.remove(), 400);
                }
            };
            setTimeout(() => toast.classList.add('toast-show'), 100);
            hideTimer = setTimeout(closeToast, 3500);
            toast.addEventListener('click', closeToast);
        }
    });
</script>
@endpush
@endif
