@extends('master')
@section('title', 'Chỉnh sửa Cơ sở - ' . $facility->name)

@section('navbar-actions')
    <x-back-button href="{{ route('facility.index', ['branch_id' => $facility->branch_id]) }}" />
@endsection

@section('content')
<div class="col-12 p-4">
    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('facility.update', $facility->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="branch_id" value="{{ $facility->branch_id }}">
                <x-form-input name="name" label="Tên cơ sở" placeholder="Nhập tên cơ sở" :value="$facility->name" />
                <x-form-input name="address" label="Địa chỉ" placeholder="Nhập địa chỉ" :value="$facility->address" />
                <x-form-actions cancelUrl="{{ route('facility.index', ['branch_id' => $facility->branch_id]) }}">Cập nhật</x-form-actions>
            </form>
        </div>
    </div>
</div>
@endsection