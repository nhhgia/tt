@extends('master')
@section('title', 'Chỉnh sửa Phòng - ' . $room->room_name)

@section('navbar-actions')
    <x-back-button href="{{ route('room.index', ['school_id' => $room->school_id]) }}" />
@endsection

@section('content')
<div class="col-12 p-4">
    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('room.update', $room->id) }}" method="POST">
                @csrf
                @method('PUT')
                <x-form-input name="room_name" label="Tên phòng" placeholder="Nhập tên phòng" :value="$room->room_name" />
                <x-form-input name="room_code" label="Mã phòng" placeholder="Nhập mã phòng" :value="$room->room_code" />
                <x-form-input name="floor" label="Tầng" type="number" placeholder="Nhập tầng" :value="$room->floor" />
                <x-form-actions cancelUrl="{{ route('room.index', ['school_id' => $room->school_id]) }}">Cập nhật</x-form-actions>
            </form>
        </div>
    </div>
</div>
@endsection