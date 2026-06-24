@extends('master')
@section('content')
            <div class="col-md-9 col-lg-10 p-4">
                <h2>Danh sách Chi nhánh</h2>
                <div class="row" id="branchesList">
                    @foreach($branches as $branch)
                        <div class="card mb-3"> 
                                <div class="card-body text-body">
                                    <h5>{{ $branch->name }}</h5>
                                    <p class="mb-1">
                                        <i class="bi bi-geo-alt"></i> {{ $branch->address }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="bi bi-telephone"></i> {{ $branch->phone }}
                                    </p>
                                    <a href="{{ route('facility.index', ['branch_id' => $branch->id]) }}">
                                        <button class="btn btn-primary btn-sm mt-2" >Xem cơ sở →</button>
                                    </a>
                                </div> 
                        </div>
                    @endforeach
                </div>
            </div>
@endsection