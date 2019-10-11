{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Daily')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Daily</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Date</td>
                                    <td>:</td>
                                    <td><input id="filterDate" type="text" name="" id="" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Shift</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterShift" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            <option value="day">Day</option>
                                            <option value="night">Night</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Disposal</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterDisposal" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            {{-- @foreach($disposals as $disposal)
                                            <option value="{{$disposal->id}}" data-content="{{$disposal->toJson()}}">{{$disposal->name}}</option>
                                            @endforeach --}}
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-4">
                            <table class=w-100>
                                <tr>
                                    <td>PIT</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterPIT"  class="form-control">
                                            <option value="">Semua</option>
                                            {{-- @foreach($pits as $pit)
                                            <option value="{{$pit->pit}}">PIT {{$pit->pit}}</option>
                                            @endforeach --}}
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>BLOK</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterBLOK" class="form-control">
                                            <option value="">Semua</option>
                                            {{-- @foreach($bloks as $blok)
                                            <option>{{$blok->blok}}</option>
                                            @endforeach --}}
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Distance</td>
                                    <td>:</td>
                                    <td>
                                        <input type="number" name="" id="filterDistance" class="form-control">
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Loader</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterLoader" class="form-control">
                                            <option value="">Semua</option>
                                            {{-- @foreach($loaders as $loader)
                                            <option value="{{$loader->id_exc}}">{{$loader->id_exc}}</option>
                                            @endforeach --}}
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Operator Loader</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterLoader" class="form-control">
                                            <option value="">Semua</option>
                                            {{-- @foreach($operators as $operator)
                                            <option value="{{$operator->id}}">{{$operator->name}}</option>
                                            @endforeach --}}
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Loaded (BCM)</td>
                                    <td>:</td>
                                    <td><input id="filterBCM" type="number" name="" id="" class="form-control"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="xlsx"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button>
                    <div class="float-right">
                        <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button>
                        <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                    </div>  
                    <br>
                    <br>
                    <table class="table table-sm display compact table-striped table-bordered" id="table__report-daily">
                        <thead class="thead-dark">
                            <tr>
                                <th>NO</th>
                                <th>TANGGAL</th>
                                <th>TOTAL HAULER</th>
                                <th>TOTAL RITASE</th>
                                <th>TOTAL PRODUCTION</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $i => $d)
                            <tr>
                                <td>{{$i + 1}}</td>
                                <td>{{$d->date}}</td>
                                <td>{{$d->total_units}}</td>
                                <td>{{$d->total_ritasi}}</td>
                                <td>{{$d->total_production}}</td>
                                <td><a href="{{route('report.record-daily.detail-prod', $d->date)}}" class="btn btn-sm btn-primary">Detail</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <td colspan="19">
                                    <div class="row">
                                        <div class="col-md-4">
                                            Total Ritasi: <input type="text" name="" id="totalRitasi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Total Production: <input type="text" name="" id="totalProduksi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Avg. Distance: <input type="text" name="" id="totalDistance" disabled>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tfoot> --}}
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
<script src="{{asset('js/laporan.js')}}"></script>
@endpush

@endsection
