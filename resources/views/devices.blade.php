@extends('master')
@section('title', 'Danh sách Thiết bị' . ($roomName ? ' - Phòng ' . $roomName : ''))
@section('navbar-actions')
    @if($schoolId)
        <x-back-button href="{{ route('room.index', ['school_id' => $schoolId]) }}" />
    @endif
@endsection

@section('content')
    <x-page-wrapper>
        @foreach($de as $fac)
            <x-card-item>
                <h5>{{ $fac->name }}</h5>
                <strong>Mã thiết bị: {{ $fac->device_code }}</strong><br>
                Danh mục: {{ $fac->category->name }}<br>
                Series: {{ $fac->serial_number }}<br>
                Ngày mua: {{ $fac->purchase_date }}<br>
                Bảo hành: {{ $fac->warranty_end }}<br>
                Tình trạng máy:
                <strong class="{{ $fac->condition_status == 'good' ? 'text-success' : ($fac->condition_status == 'fair' ? 'text-warning' : 'text-danger') }}">
                    {{ $fac->condition_status }}
                </strong><br>
                <a href="{{ route('device.detail', $fac->id) }}" class="btn btn-outline-primary btn-sm mt-2">Xem chi tiết</a>
            </x-card-item>
        @endforeach
    </x-page-wrapper>
@endsection