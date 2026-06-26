@extends('master')
@section('content')
    
    <div class="col-md-9 col-lg-10 p-4">
                    <x-breadcrumb :items="[
                        ['label' => 'Chi nhánh' . ($currentBranch ? ' (' . $currentBranch->name . ')' : ''), 'url' => url('/')],
                        ['label' => 'Cơ sở'],
                    ]" />
                    <h2 class="page-heading">Danh sách Cơ sở</h2>
                    <div class="row g-3" id="facilitiesList">
    @foreach($facy as $fac)
                         <div class="col-md-6">
                            <x-card>
                                <h5>{{ $fac->name }}</h5>
                                <p><strong>Số lượng phòng: </strong> <x-badge type="info" :text="$fac->room_count" /></p>
                                <p class="text-body">Địa chỉ: {{ $fac->address }}</p>
                                <a href="{{ route('room.index', ['school_id' => $fac->id]) }}">
                                    <button class="btn-custom btn-custom-primary btn-custom-sm mt-2">Xem danh sách thiết bị</button>
                                </a>
                            </x-card>
                        </div>
      @endforeach
                    </div>
    </div>
@endsection
