{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Hourly</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Search</td>
                                    <td>:</td>
                                    <td><input id="filterSearch" type="text" name="" id="" class="form-control"></td>
                                </tr>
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
                                            <option value="pagi">Pagi</option>
                                            <option value="malam">Malam</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Project Area</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterArea" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}" data-content="{{$area->toJson()}}">{{$area->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Operator</td>
                                    <td>:</td>
                                    <td><input id="filterOperator" type="text" name="" id="" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Disposal</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterDisposal" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($disposals as $disposal)
                                            <option value="{{$disposal->id}}" data-content="{{$disposal->toJson()}}">{{$disposal->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class=w-100>
                                <tr>
                                    <td>Loading Point</td>
                                    <td>:</td>
                                    <td>
                                        <input type="text" name="" id="filterFrontLoading" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Distance</td>
                                    <td>:</td>
                                    <td>
                                        <input type="text" name="" id="filterDistance" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Loaded</td>
                                    <td>:</td>
                                    <td><input id="filterLoaded" type="text" name="" id="" class="form-control"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br>
                    <button class="btn-secondary" data-toggle="export" data-type="excel"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button>
                    <div class="float-right">
                        <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button>
                        <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                    </div>
                    <br>
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__report-hourly">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>HOUR</th>
                                <th>DATE</th>
                                <th>ID TAG</th>
                                <th>UNIT HOULER</th>
                                <th>OPERATOR</th>
                                <th>RITASI</th>
                                <th>LOADED (BCM)</th>
                                <th>DISTANCE</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="10">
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
                        </tfoot>
                    </table>
                    {{-- @else
                    @include('components.alert-disposal')                    
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="detailRitasi" tabindex="-1" role="dialog" aria-labelledby="detailRitasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="detailRitasiLabel">Detail Ritasi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <dl class="row">
                <dt class="col-sm-3">TAG</dt>
                <dd class="col-sm-9" id="detail__tag"></dd>
                <dt class="col-sm-3 text-truncate">OPERATOR</dt>
                <dd class="col-sm-9" id="detail__operator"></dd>
                <dt class="col-sm-3">UNIT HOULER</dt>
                <dd class="col-sm-9" id="detail__unit"></dd>
            </dl>
            <table id="table__detail" class="table display compact table-striped table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>NO</th>
                        <th>TAG</th>
                        <th>FRONT LOADING</th>
                        <th>LOADED</th>
                        <th>DISTANCE</th>
                        <th>DATE</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.5/css/fixedHeader.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.3.1/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.3.1/js/buttons.html5.min.js"></script>
<script src="{{asset('js/laporan.js')}}"></script>
@endpush

@endsection
