@extends('master')
@section('title', 'Tạo phòng mới')

@section('navbar-actions')
    <x-back-button href="{{ route('room.index', ['school_id' => $schoolId]) }}" />
@endsection

@section('content')
<div class="col-12 p-4">
    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('room.store') }}" method="POST">
                @csrf
                <input type="hidden" name="school_id" value="{{ $schoolId }}">
                <x-form-input name="room_name" label="Tên phòng" placeholder="Nhập tên phòng" />
                <x-form-input name="room_code" label="Mã phòng" placeholder="Nhập mã phòng" />
                <x-form-input name="floor" label="Tầng" type="number" placeholder="Nhập tầng" />
                <x-form-actions cancelUrl="{{ route('room.index', ['school_id' => $schoolId]) }}">Tạo mới</x-form-actions>
            </form>
        </div>
    </div>
</div>
@endsection