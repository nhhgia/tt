@extends('master')
@section('title', 'Chỉnh sửa Chi nhánh - ' . $branch->name)

@section('navbar-actions')
    <x-back-button href="{{ route('branch.index') }}" />
@endsection

@section('content')
<div class="col-12 p-4">
    <x-validation-errors />

    <div class="card">
        <div class="card-body">
            <form action="{{ route('branch.update', $branch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <x-form-input name="name" label="Tên chi nhánh" placeholder="Nhập tên chi nhánh" :value="$branch->name" />
                <x-form-input name="address" label="Địa chỉ" placeholder="Nhập địa chỉ" :value="$branch->address" />
                <x-form-input name="phone" label="Số điện thoại" :required="false" placeholder="Nhập số điện thoại" :value="$branch->phone" />
                <x-form-actions cancelUrl="{{ route('branch.index') }}">Cập nhật</x-form-actions>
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