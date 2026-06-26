@extends('master')
@section('title', 'Phân loại theo tình trạng')
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <x-breadcrumb :items="[
            ['label' => 'Tình trạng thiết bị'],
        ]" />
        <h2 class="page-heading">Phân loại theo tình trạng thiết bị</h2>

        {{-- Theo tình trạng vật lý (condition_status) --}}
        <h4 class="mt-4 mb-3" style="color: var(--color-dark);">Theo tình trạng vật lý</h4>
        <div class="row g-3">
            @php
                $conditionTypes = [
                    'good' => ['label' => 'Tốt', 'icon' => 'bi-emoji-smile', 'class' => 'badge-good'],
                    'fair' => ['label' => 'Khá', 'icon' => 'bi-emoji-neutral', 'class' => 'badge-fair'],
                    'bad' => ['label' => 'Kém', 'icon' => 'bi-emoji-frown', 'class' => 'badge-bad'],
                ];
            @endphp
            @foreach($conditionTypes as $key => $info)
                @php $count = $conditionCounts[$key] ?? 0; @endphp
                <div class="col-md-4">
                    <a href="{{ route('devices.byStatus', ['condition_status', $key]) }}" style="text-decoration: none; color: inherit;">
                        <x-card>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-light); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    <i class="bi {{ $info['icon'] }}" style="color: var(--color-secondary);"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $info['label'] }}</h5>
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-between align-items-center">
                                <span class="badge-custom {{ $info['class'] }}">{{ $count }} thiết bị</span>
                                <small style="color: var(--color-primary); font-weight: 500;">Xem →</small>
                            </div>
                        </x-card>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Theo trạng thái hoạt động (status) --}}
        <h4 class="mt-5 mb-3" style="color: var(--color-dark);">Theo trạng thái hoạt động</h4>
        <div class="row g-3">
            @php
                $statusTypes = [
                    'available' => ['label' => 'Khả dụng', 'icon' => 'bi-check-circle', 'class' => 'badge-available'],
                    'borrowed' => ['label' => 'Đang mượn', 'icon' => 'bi-arrow-right-circle', 'class' => 'badge-borrowed'],
                    'maintenance' => ['label' => 'Bảo dưỡng', 'icon' => 'bi-tools', 'class' => 'badge-maintenance'],
                    'broken' => ['label' => 'Hỏng', 'icon' => 'bi-exclamation-triangle', 'class' => 'badge-broken'],
                ];
            @endphp
            @foreach($statusTypes as $key => $info)
                @php $count = $statusCounts[$key] ?? 0; @endphp
                <div class="col-md-3">
                    <a href="{{ route('devices.byStatus', ['status', $key]) }}" style="text-decoration: none; color: inherit;">
                        <x-card>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-light); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    <i class="bi {{ $info['icon'] }}" style="color: var(--color-secondary);"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $info['label'] }}</h5>
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-between align-items-center">
                                <span class="badge-custom {{ $info['class'] }}">{{ $count }} thiết bị</span>
                                <small style="color: var(--color-primary); font-weight: 500;">Xem →</small>
                            </div>
                        </x-card>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection