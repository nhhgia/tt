@extends('master')
@section('title', 'Phân loại thiết bị')
@section('content')
    <div class="col-md-9 col-lg-10 p-4">
        <x-breadcrumb :items="[
            ['label' => 'Phân loại thiết bị'],
        ]" />
        <h2 class="page-heading">Phân loại thiết bị</h2>

        <div class="row g-3 mt-2">
            @foreach($categories as $cat)
                <div class="col-md-4">
                    <a href="{{ route('devices.byCategory', $cat->id) }}" style="text-decoration: none; color: inherit;">
                        <x-card>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-primary-light); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    @php
                                        $icons = [
                                            'Projector' => 'bi-projector',
                                            'Computer' => 'bi-pc-display',
                                            'Laptop' => 'bi-laptop',
                                            'Display' => 'bi-tv',
                                            'Printer' => 'bi-printer',
                                            'Scanner' => 'bi-scanner',
                                            'Audio' => 'bi-speaker',
                                            'Interactive' => 'bi-easel',
                                            'Network' => 'bi-wifi',
                                            'Furniture' => 'bi-box-seam',
                                        ];
                                    @endphp
                                    <i class="bi {{ $icons[$cat->name] ?? 'bi-device-hdd' }}" style="color: var(--color-primary);"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $cat->name }}</h5>
                                    <p class="mb-0 text-muted" style="font-size: 0.85rem;">{{ $cat->description ?? '' }}</p>
                                </div>
                            </div>
                            <div class="mt-3 d-flex justify-content-between align-items-center">
                                <span class="badge-custom badge-good">{{ $cat->devices_count }} thiết bị</span>
                                <small style="color: var(--color-primary); font-weight: 500;">Xem →</small>
                            </div>
                        </x-card>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection