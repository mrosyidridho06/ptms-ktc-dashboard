{{-- {{dd(gethostname())}} --}}

@php
$hours = [
    '07:00 - 08:00',
    '09:00 - 10:00',
    '10:00 - 11:00',
    '12:00 - 13:00',
    '14:00 - 15:00',
    '16:00 - 17:00',
];

$problems = [
    'FRONT SEMPIT',
    'MAINTENANCE'
];
@endphp

@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Productivity Problem</h1>
            <div class="card">
                <div class="card-body">
                    <div id="filter">
                        <div class="row">
                            <div class="col-md-4">
                                <table>
                                    <tr>
                                        <td>Date</td>
                                        <td>:</td>
                                        <td><input class="form-control" type="text" name="filter_date" id="filterDate"></td>
                                    </tr>
                                    <tr>
                                        <td>Shift</td>
                                        <td>:</td>
                                        <td>
                                            <select class="form-control" name="filter_shift" id="filterShift">
                                                <option value="day">Day</option>
                                                <option value="day">Night</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Project Area</td>
                                        <td>:</td>
                                        <td>
                                            <select class="form-control" name="filter_shift" id="filterShift">
                                                @foreach($areas as $area)
                                                <option value="{{$area->id}}">{{$area->name}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <br>
                        <button class="btn btn-primary" data-target="#addData" data-toggle="modal"><i class="fa fa-plus"></i> Tambah Data</button>
                        <div class="modal fade" id="addData" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailRitasiLabel">Tambah Data</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="">Hour</label>
                                            <select name="" id="" class="form-control">
                                                @foreach($hours as $hour)
                                                <option value="">{{$hour}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Unit</label>
                                            {{-- {{dd($units->unique('name'))}} --}}
                                            <select name="" id="" class="form-control">
                                                @foreach($units->unique('name') as $unit)
                                                <option value="">{{$unit->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Problem</label>
                                            <textarea class="form-control" name="" id="" cols="30" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary" data-dismiss="modal">Tambah Data</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>  
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__productivityProblem">
                        <thead class="thead-dark">
                            <tr>
                                <th>Hour</th>
                                <th>Unit</th>
                                <th>Problem</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td>07:00 - 08:00</td>
                                    <td>2212</td>
                                    <td>MAINTENANCE</td>
                                    <td class="text-right">
                                        <button class="btn btn-primary btn-sm" disabled><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-sm" disabled><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>13:00 - 14:00</td>
                                    <td>2226</td>
                                    <td>REFUELING</td>
                                    <td class="text-right">
                                        <button class="btn btn-primary btn-sm" disabled><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-sm" disabled><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('/css/fixedHeader.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
<script>
    jQuery(document).ready(function(){
        $("#table__productivityProblem").DataTable({
            order: [[1, 'desc']],
        });

        $('#filterDate').datepicker()

    })
</script>
@endpush

@endsection
