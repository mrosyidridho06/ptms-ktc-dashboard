@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="title float-left">{{ __('Dashboard') }}</h1>

    <div class="text-right">
        <input type="text" id="filterPeriode" name="periode" class="form-control" value="" style="display:inline-block; width:auto" />

        {{-- <select name="" id="" class="form-control" style="display:inline-block; width:auto;" aria-placeholder="Shift">
            <option value="0">Periode</option>
            <option value="0">Pagi</option>
            <option value="0">Siang</option>
            <option value="0">Malam</option>
        </select> --}}
        <select name="" id="" class="form-control" style="display:inline-block; width:auto" aria-placeholder="Shift">
            <option value="0">Shift</option>
            <option value="0">Pagi</option>
            <option value="0">Siang</option>
            <option value="0">Malam</option>
        </select>
        <select name="" id="" class="form-control" style="display:inline-block; width:auto">
            <option value="0">Unit A</option>
            <option value="0">Unit B</option>
            <option value="0">Unit C</option>
        </select>
        <br>
        <br>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            {{-- <div class="row">
                <div class="col-md-3">
                    <div class="card flex-row flex-wrap">
                        <div class="card-body px-2">
                            <h4 class="card-title"><i class="fa fa-truck"></i> Unit</h4>
                            <p class="card-text">
                                <div class="float-right">
                                    <h4 style="display:inline-block">150</h4>
                                </div>
                                Total
                            </p>
                        </div>
                    </div>
        
                </div>
                <div class="col-md-3">
                    <div class="card flex-row flex-wrap">
                        <div class="card-body px-2">
                            <h4 class="card-title"><i class="fa fa-truck"></i> Unit</h4>
                            <p class="card-text">
                                <div class="float-right">
                                    <h4 style="display:inline-block">150</h4>
                                </div>
                                Total
                            </p>
                        </div>
                    </div>
        
                </div>
                <div class="col-md-3">
                    <div class="card flex-row flex-wrap">
                        <div class="card-body px-2">
                            <h4 class="card-title"><i class="fa fa-truck"></i> Unit</h4>
                            <p class="card-text">
                                <div class="float-right">
                                    <h4 style="display:inline-block">150</h4>
                                </div>
                                Total
                            </p>
                        </div>
                    </div>
        
                </div>
                <div class="col-md-3">
                    <div class="card flex-row flex-wrap">
                        <div class="card-body px-2">
                            <h4 class="card-title"><i class="fa fa-truck"></i> Unit</h4>
                            <p class="card-text">
                                <div class="float-right">
                                    <h4 style="display:inline-block">150</h4>
                                </div>
                                Total
                            </p>
                        </div>
                    </div>
        
                </div>
            </div>
            <br>
            <br> --}}
        </div>
        <div class="col-md-12">
            @include('components.alert-disposal')
            <div class="card">
                <div class="card-header">
                    Dashboard
                </div>
                <div class="card-body">
                    {{-- <div class="alert alert-info text-center">
                        <i class="fa fa-info-circle"></i> Data ini hanya demo
                    </div> --}}
                    <div class="row">
                        <div class="col-md-4">
                            {{-- <table class="table">
                                <tr>
                                    <td>Disposal</td>
                                    <td>:</td>
                                    <td><b>{{$selected_disposal->name ?? '-'}}</b></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>:</td>
                                    <td><b>{!!$selected_disposal->status ?? '-'!!}</b></td>
                                </tr>
                            </table> --}}
                            <div class="card flex-row flex-wrap">
                                <div class="card-header margin-balance border-0 flex-row justify-content-center margin">
                                    <img src="{{asset('images/home.png')}}" alt="" style="height:50px">
                                </div>
                                <div class="card-body px-2">
                                    <h4 class="card-title">Ritasi</h4>
                                    <p class="card-text">
                                        <div class="float-right">
                                            <h4 style="display:inline-block"><span id="aggr_total_ritasi">-</span></h4>
                                            {{-- <h4 style="display:inline-block">150 (<span class="text-success">&#x2197 45%</span>)</h4> --}}
                                        </div>
                                        Total
                                    </p>
                                </div>
                            </div>
                            <div class="card flex-row flex-wrap">
                                <div class="card-header margin-balance border-0 flex-row justify-content-center margin">
                                    <img src="{{asset('images/manufacture.png')}}" alt="" style="height:50px">
                                </div>
                                <div class="card-body px-2">
                                    <h4 class="card-title">Produksi (BCM)</h4>
                                    <p class="card-text">
                                        <div class="float-right">
                                            <h4 style="display:inline-block"><span id="aggr_total_loaded">-</span></h4>
                                            {{-- <h4 style="display:inline-block">1.231 (<span class="text-danger">&#x2199 3%</span>)</h4> --}}
                                        </div>
                                        Total
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex flex-row" style="justify-content:space-between">
                                <div>
                                    <a href="#" class="btn btn-primary btn__switch-chart" data-type="line"><i class="fa fa-area-chart" aria-hidden="true"></i></a>
                                    <a href="#" class="btn btn-default btn__switch-chart" data-type="bar"><i class="fa fa-bar-chart" aria-hidden="true"></i></a>
                                </div>
                                <div class="d-flex">
                                    <select name="" id="filterDisposal" class="form-control" style="display:inline-block">
                                        <option value="">All</option>
                                        @foreach($disposals as $disposal)
                                        <option value="{{$disposal->id}}" data-content="{{$disposal->host}}">{{$disposal->name}}</option>
                                        @endforeach
                                    </select>
                                    <select name="" id="" class="form-control" style="display:inline-block">
                                        <option value="0">Daily</option>
                                        <option value="0">Weekly</option>
                                        <option value="0">Annualy</option>
                                    </select>
                                </div>
                            </div>
                            <canvas id="myChart" width="400" height="200"></canvas>
                            <div class="text-center">
                                {{-- <select name="" id="" class="form-control" style="display:inline-block; width:150px">
                                    <option value="ritasi">Ritasi</option>
                                    <option value="loaded">Produksi</option>
                                </select> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>

    
</div>

@push('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.css" integrity="sha256-IvM9nJf/b5l2RoebiFno92E5ONttVyaEEsdemDC6iQA=" crossorigin="anonymous" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<style>
    .card-header.margin-balance {
        padding: 1.25rem !important
    }
</style>
@endpush
@push('footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js" integrity="sha256-xKeoJ50pzbUGkpQxDYHD7o7hxe0LaOGeguUidbq6vis=" crossorigin="anonymous"></script>
<script src="{{asset('js/dashboard.js')}}"></script>
<script>
        // $(function() {
        //   $('input[name="daterange"]').daterangepicker({
        //     opens: 'left'
        //   }, function(start, end, label) {
        //     console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        //   });
        // });
        </script>
@endpush

@endsection
