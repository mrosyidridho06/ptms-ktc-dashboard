{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Summary</h1>
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th></th>
                                <th>RET</th>
                                <th>BCM</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($persons->groupBy('position') as $key => $person)
                            <tr style="background:#333; color:white">
                                <td colspan="3">{{strtoupper($key)}}</td>
                            </tr>
                            @foreach($person as $employe)
                            <tr>
                                <td>{{$employe->name}}</td>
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
                                <td>{{$employe->setupunits()->first()->houler->model->name}}</td>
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
{{-- <script>
    jQuery(document).ready(function(){
        $('#table__report-hourly').DataTable({
            scrollX: true
        })
    })
</script> --}}
@endpush

@endsection
