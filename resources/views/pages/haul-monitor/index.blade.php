{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container" id="page__select-disposal">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                
            </div>
            <h1 class="title">Pilih Disposal</h1>
            <div class="card">
                <div class="card-body">
                    <select class="form-control" name="" id="input__disposal">
                        <option value="1">Disposal I</option>
                    </select>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" id="btn__select_disposal">
                        Pilih
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('js/haul-monitor.js')}}"></script>
@endpush

@endsection
