@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container">
    <h1 class="title">{{ __('Dashboard') }}</h1>
    <div class="row justify-content-center">
        <div class="col-md-12">
            @include('components.alert-disposal')
            <div class="card">
                <div class="card-header">
                    Dashboard
                </div>
                <div class="card-body">
                    <div id="filter__chart">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Tanggal</label>
                                    <input type="text" id="filterPeriode" name="periode" class="form-control" value="" style="display:inline-block;" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Disposal</label>
                                    <select name="" id="filterDisposal" class="form-control" style="display:inline-block">
                                        <option value="">Pilih Disposal</option>
                                        @foreach($disposals as $disposal)
                                        <option value="{{$disposal->id}}" data-content="{{$disposal->host}}">{{$disposal->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Shift</label>
                                    <select name="" id="filterDisposal" class="form-control" style="display:inline-block">
                                        <option value="">Semua</option>
                                        <option>day</option>
                                        <option>night</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Unit</label>
                                    <select name="" id="filterDisposal" class="form-control" style="display:inline-block">
                                        <option value="">Semua</option>
                                        <option>2210</option>
                                        <option>2211</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <i>Menampilkan data periode <span id="periode_value"></span></i>
                            <br>
                            <br>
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
                                    <button id="refresh_chart" class="btn btn-secondary"><i class="fa fa-refresh" aria-hidden="true"></i></button>
                                </div>
                            </div>
                            <canvas id="myChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>

    
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/Chart.css')}}" integrity="sha256-IvM9nJf/b5l2RoebiFno92E5ONttVyaEEsdemDC6iQA=" crossorigin="anonymous" />
<link rel="stylesheet" type="text/css" href="{{asset('css/daterangepicker.css')}}" />
<style>
    .card-header.margin-balance {
        padding: 1.25rem !important
    }
</style>
@endpush
@push('footer')
<script src="{{asset('/js/Chart.bundle.min.js')}}" integrity="sha256-xKeoJ50pzbUGkpQxDYHD7o7hxe0LaOGeguUidbq6vis=" crossorigin="anonymous"></script>
<script src="{{asset('js/dashboard.js')}}"></script>
@endpush

@endsection
