{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Summary')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Summary</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('report.summary')}}">
                                <div class="form-group">
                                    <label for="">Pencarian</label>
                                    <input type="text" name="name" value="{{request()->query('name')}}" id="" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal</label>
                                    <input type="text" name="date" id="" value="{{request()->query('date')}}" class="form-control datepicker">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Cari
                                </button>
                                <a href="{{route('report.summary')}}" class="btn btn-secondary">
                                    <i class="fa fa-search"></i> Reset
                                </a>
                                <div class="pull-right">
                                    <button type="submit" name="export" value="true" class="btn btn-primary" href="{{route('report.summary.export')}}">
                                        <i class="fa fa-download"></i> Export data
                                    </button>
                                </div>
                            </form>
                            <br>
                            <br>
                        </div>
                    </div>

                    <table id="table__summary" class="table table-sm">
                        <thead>
                            <tr>
                                <th colspan="2"></th>
                                <th>RET</th>
                                <th>BCM</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($persons->groupBy('position') as $position => $person)
                            @if($position == 'driver')
                            <tr>
                                <th></th>
                                <th>UNIT</th>
                                <th>RET</th>
                                <th>BCM</th>
                            </tr>
                            @endif
                            <tr style="background:#333; color:white">
                                <td colspan="4">{{strtoupper($position)}}</td>
                            </tr>
                            
                            @foreach($person as $employe)
                            @if($position == 'driver')
                            <tr>
                                <td>{{$employe->name}}</td>
                                <td>{{$employe->setupunits()->first()->houler->model->name ?? null}}</td>
                                <td>{{$employe->totalRitasi()}}</td>
                                <td>{{$employe->totalBCM()}}</td>
                            </tr>
                            @else
                            <tr>
                                <td colspan="2">{{$employe->name}}</td>
                                <td>{{$employe->totalRitasi()}}</td>
                                <td>{{$employe->totalBCM()}}</td>
                            </tr>
                            @endif
                            @endforeach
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
            opens: 'left',
            // startDate: null,
            // endDate: null,
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
          });

        // $('#table__summary').DataTable({
        //     paging: false
        // });
    })
</script>
@endpush

@endsection
