@extends('master')
@section('content')
   
    <div class="col-md-9 col-lg-10 p-4">
                    <h2>Danh sách Cơ sở</h2>
                    <div class="row" id="facilitiesList">
    @foreach($facy as $fac)
                         <div class="col-md-9">
                            <div class="card">
                                <div class="card-body">
                                    <h5>{{ $fac->name }}</h5>
                                    <p><strong>Số lượng phòng: {{ $fac->room_count }}</strong></p>
                                    <p class="text-body fs-5">Địa chỉ: {{ $fac->address }}</p>
                                    <a href="{{ route('room.index', ['school_id' => $fac->id]) }}">
                                    <button class="btn btn-primary btn-sm mt-2">Xem danh sách thiết bị</button>
                                    </a>
                                </div>
                            </div>
                        </div>
      @endforeach
                    </div>
    </div>
@endsection