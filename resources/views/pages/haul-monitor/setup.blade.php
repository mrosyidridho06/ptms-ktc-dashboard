@extends('layouts.app')
@section('title', 'Setup Unit')
@section('content')
<div class="container-fluid" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
            </div>
            <div class="float-right">
                <a href="{{url()->previous()}}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Setup Unit</h1>
            <div class="card">
                <div class="card-body">

                    @if($houlers->count() == 0)
                    <div class="alert alert-danger">
                        Silahkan isi data unit terlebih dahulu
                    </div>
                    @endif
                    @if(!$checkFrontLoading)
                    <div class="alert alert-danger">
                        Silahkan isi data front loading terlebih dahulu
                    </div>
                    @endif
                    <input type="hidden" name="" id="selected_disposal" value="{{$disposal->id}}">
                    <div class="row">
                        <div class="col-md-4">
                            <dl class="row">
                                <dt class="col-sm-3">Dumping</dt>
                                <dd class="col-sm-9">{{$disposal->name}}</dd>
                                <dt class="col-sm-3">Tanggal</dt>
                                <dd class="col-sm-9">{{now()->format('d M Y')}}</dd>
                                <dt class="col-sm-3">Shift</dt>
                                <dd class="col-sm-9">
                                    @php
                                    $shift = get_shift()->name;
                                    @endphp
                                    <input type="hidden" id="selected_shift" value="{{$shift}}">
                                    {{$shift}}
                                </dd>
                                <dt class="col-sm-3">Supervisor</dt>
                                <dd class="col-sm-9">
                                    <select name="" id="selected_supervisor" class="form-control" style="width:100%">
                                        <option value="">Pilih Supervisor</option>
                                    </select>
                                </dd>
                                <dt class="col-sm-3">Foreman</dt>
                                <dd class="col-sm-9">
                                    <select name="" id="selected_foreman" class="form-control" style="width:100%">
                                        <option value="">Pilih Foreman</option>
                                    </select>
                                </dd>
                            </dl>
                        </div>
                    </div>
                    <hr/>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <select name="" id="select__add_houler" class="form-control" style="flex:1">
                                    @foreach($houlers as $houler)
                                    <option value="{{$houler->id}}">{{$houler->id}}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-secondary" id="btn__add_houler">
                                    Tambah Unit
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <br>
                            <br>
                            <div id="unit__selected" style="display:none">
                                <span id="total__unit_selected"></span> Unit Terpilih, <button class="btn btn-sm btn-danger" id="btn__reset_unit">Reset</button>
                            </div>
                            <table id="table__list-setups" class="table table-sm" valign="center" style="vertical-align:center; text-align:center">
                                <thead>
                                    <tr>
                                        <th rowspan="2">No</th>
                                        <th rowspan="2">Driver</th>
                                        <th rowspan="2">Hauler</th>
                                        <th colspan="2">Hourmeter</th>
                                        <th colspan="2">Kilometer</th>
                                        <th rowspan="2">Loader (Exca)</th>
                                        <th colspan="2">Hourmeter Exca</th>
                                        <th rowspan="2">Operator</th>
                                        <th rowspan="2">Front Loading</th>
                                        <th rowspan="2">#</th>
                                    </tr>
                                    <tr>
                                        <th>Awal</th>
                                        <th>Akhir</th>
                                        <th>Awal</th>
                                        <th>Akhir</th>
                                        <th>Awal</th>
                                        <th>Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="text-right">
                        {{-- <button class="btn btn-primary" data-toggle="modal" data-target="#modal__preview">
                            <i class="fa fa-eye"></i> Preview
                        </button> --}}
                        <button class="btn btn-primary" id="btn__submit_setup">
                            <i class="fa fa-check"></i> Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__preview" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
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
<script src="{{asset('js/setup.js')}}"></script>
@endpush

@endsection
