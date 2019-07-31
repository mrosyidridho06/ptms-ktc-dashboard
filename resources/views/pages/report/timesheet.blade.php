{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                {{-- <select name="" id="" class="form-control" style="display:inline-block; width: auto">
                    <option value="">Periode</option>
                    <option value="">Disposal B</option>
                </select> --}}
            </div>
            <h1 class="title">Record Time Sheet</h1>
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
                                            <option value="">Pagi</option>
                                            <option value="">Malam</option>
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
                                        <select id="filterProject" name="" id="" class="form-control">
                                            <option value="">Area001</option>
                                            <option value="">Area002</option>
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
                                            <option value="">Disposal A</option>
                                            <option value="">Disposal B</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class=w-100>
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
                                <tr>
                                    <td colspan="3">
                                        <div class="text-right" style="padding-top:5px">
                                            
                                            <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button>
                                            <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br>
                    <div class="text-right">
                        <button class="btn-secondary"><i class="fa fa-download"></i> Export to Excel</button>
                        <button class="btn-secondary"><i class="fa fa-download"></i> Export to PDF</button>
                    </div>
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__report-timesheet">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>ID TAG</th>
                                <th>OPERATOR</th>
                                <th>UNIT HOULER</th>
                                <th>DISPOSAL</th>
                                <th>FRONT LOADING</th>
                                <th>LOADED (BCM)</th>
                                <th>DATE IN DISPOSAL</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="8">
                                    <div class="row">
                                        <div class="col-md-4">
                                            Total Ritasi: <input type="text" value="150" name="" id="" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            Total Production: <input type="text" value="150" name="" id="" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            Avg. Distance: <input type="text" value="150" name="" id="" readonly>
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
            <table class="table display compact table-striped table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>ID TAG</th>
                        <th>UNIT HOULER</th>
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
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
<script src="{{asset('js/laporan.js')}}"></script>
@endpush

@endsection
