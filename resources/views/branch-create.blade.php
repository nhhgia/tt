@extends('master')
@section('title', 'Tạo chi nhánh mới')
@section('content')
<div class="col-12 p-4">
    <x-page-header title="Tạo chi nhánh mới">
        <x-back-button href="{{ route('branch.index') }}" />
    </x-page-header>

    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('branch.store') }}" method="POST">
                @csrf
                <x-form-input name="name" label="Tên chi nhánh" placeholder="Nhập tên chi nhánh" />
                <x-form-input name="address" label="Địa chỉ" placeholder="Nhập địa chỉ" />
                <x-form-input name="phone" label="Số điện thoại" :required="false" placeholder="Nhập số điện thoại" />
                <x-form-actions cancelUrl="{{ route('branch.index') }}">Tạo mới</x-form-actions>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function() {
    var phone = document.getElementById('phone');
    phone.value = phone.value.replace(/\s/g, '');
});
</script>
@endsection