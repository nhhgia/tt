{{-- Modal Component --}}
{{-- Usage:
    <x-modal id="myModal" title="Chi tiết">
        Nội dung...
        <x-slot:footer>
            <button class="btn-custom btn-custom-secondary" onclick="closeModal('myModal')">Đóng</button>
        </x-slot:footer>
    </x-modal>
--}}
@props(['id' => 'modal', 'title' => 'Modal', 'footer' => null])

<div id="{{ $id }}" class="modal-overlay-custom" onclick="if(event.target === this) closeModal('{{ $id }}')">
    <div class="modal-content-custom">
        <div class="modal-header-custom">
            <h3>{{ $title }}</h3>
            <button class="modal-close-custom" onclick="closeModal('{{ $id }}')">&times;</button>
        </div>
        <div class="modal-body-custom">
            {{ $slot }}
        </div>
        @if($footer)
            <div class="modal-footer-custom">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function openModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = '';
}
</script>
@endpush