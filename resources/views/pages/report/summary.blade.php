{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Summary')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Summary</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Pencarian</label>
                                <input type="text" name="" id="" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal</label>
                                <input type="text" name="" id="" class="form-control datepicker">
                            </div>
                            <button class="btn btn-primary">
                                <i class="fa fa-search"></i> Cari
                            </button>
                            <a class="btn btn-primary" href="{{route('report.summary.export')}}">
                                <i class="fa fa-download"></i> Export data
                            </a>
                            <br>
                            <br>
                        </div>
                    </div>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th colspan="2"></th>
                                <th>RET</th>
                                <th>BCM</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($persons->groupBy('position') as $key => $person)
                            <tr style="background:#333; color:white">
                                <td colspan="4">{{strtoupper($key)}}</td>
                            </tr>
                            @foreach($person as $employe)
                            <tr>
                                <td colspan="2">{{$employe->name}}</td>
                                <td>{{$employe->totalRitasi()}}</td>
                                <td>{{$employe->totalBCM()}}</td>
                            </tr>
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>

                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th></th>
                                <th>UNIT</th>
                                <th>RET</th>
                                <th>BCM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="background:#333; color:white">
                                <td colspan="4">DRIVER</td>
                            </tr>
                            @foreach($drivers as $employe)
                            <tr>
                                <td>{{$employe->name}}</td>
                                <td>{{$employe->setupunits()->first()->houler->model->name ?? null}}</td>
                                <td>{{$employe->totalRitasi()}}</td>
                                <td>{{$employe->totalBCM()}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('/css/fixedHeader.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
{{-- <script src="{{asset('js/laporan.js')}}"></script> --}}
<script>
    jQuery(document).ready(function(){
        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
        })
    })
</script>
@endpush

@endsection
