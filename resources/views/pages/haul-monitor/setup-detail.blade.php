@extends('layouts.app')
@section('title', 'Detail Setup')
@section('content')
<div class="container-fluid" id="page__setup-detail">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
            </div>
            <div class="float-right">
                <a href="{{url()->previous()}}" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Setup Unit</h1>
            <div class="card">
                <div class="card-body">

                    <input type="hidden" name="disposal_id" id="selected_disposal" value="{{$setup->disposal_id}}">
                    <input type="hidden" name="setup_id" value="{{$setup->id}}">
                    <dl class="row">
                        <dt class="col-sm-3">Dumping</dt>
                        <dd class="col-sm-9">{{$setup->disposal->name}}</dd>
                        <dt class="col-sm-3">Tanggal</dt>
                        <dd class="col-sm-9">{{$setup->date}}</dd>
                        <dt class="col-sm-3">Shift</dt>
                        <dd class="col-sm-9">{{$setup->shift}}</dd>
                        <dt class="col-sm-3">Supervisor</dt>
                        <dd class="col-sm-9">{{$setup->supervisor->name}}</dd>
                        <dt class="col-sm-3">Foreman</dt>
                        <dd class="col-sm-9">{{$setup->foreman->name}}</dd>
                    </dl>
                    <hr/>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="table__list-setups" class="table table-sm" valign="center" style="vertical-align:center; text-align:center">
                                <thead>
                                    <tr>
                                        <th rowspan="2">No</th>
                                        <th rowspan="2">Driver</th>
                                        <th rowspan="2">Hauler</th>
                                        <th colspan="2">Hourmeter</th>
                                        <th colspan="2">Kilometer</th>
                                        <th rowspan="2">Loader (Exca)</th>
                                        <th rowspan="2">Operator</th>
                                        <th rowspan="2">Front Loading</th>
                                        <th rowspan="2">Total Ritasi</th>
                                        <th rowspan="2">#</th>
                                    </tr>
                                    <tr>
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
                @if($setup->isUpdateable())
                <div class="card-footer">
                    <div class="text-right">
                        <button class="btn btn-primary" id="btn__save_setup">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
                @endif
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
<script src="{{asset('js/setups.js')}}"></script>
@endpush

@endsection
