@extends('master')
@section('content')
   
    <div class="col-md-9 col-lg-10 p-4">
                    <h2>Danh sách phòng tại {{ $room->first()->facility->name}} </h2>
                    <div class="row" id="facilitiesList">
    @foreach($room as $fac)
                         <div class="col-md-9">
                            <div class="card">
                                <div class="card-body">
                                    <h5>{{ $fac->room_name }}</h5>
                                    <p><strong>mã phòng:  {{ $fac->room_code }} </strong></p>
                                    <p><strong>Số lượng thiết bị: {{ $fac->devices_count }}</strong></p>
                                    <p class="text-body fs-5">tầng {{ $fac->floor }}</p>
                                    <a href="{{ route('devices.index', ['classroom_id' => $fac->id]) }}">
                                    <button class="btn btn-primary btn-sm mt-2">Xem danh sách thiết bị</button>
                                    </a>
                                </div>
                            </div>
                        </div>
      @endforeach
                    </div>
    </div>
@endsection