@extends('master')
@section('title', 'Tạo cơ sở mới')
@section('content')
<div class="col-12 p-4">
    <x-page-header title="Tạo cơ sở mới">
        <x-back-button href="{{ route('facility.index', ['branch_id' => $branchId]) }}" />
    </x-page-header>

    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('facility.store') }}" method="POST">
                @csrf
                <input type="hidden" name="branch_id" value="{{ $branchId }}">
                <x-form-input name="name" label="Tên cơ sở" placeholder="Nhập tên cơ sở" />
                <x-form-input name="address" label="Địa chỉ" placeholder="Nhập địa chỉ" />
                <x-form-actions cancelUrl="{{ route('facility.index', ['branch_id' => $branchId]) }}">Tạo mới</x-form-actions>
            </form>
        </div>
    </div>
</div>
@endsection