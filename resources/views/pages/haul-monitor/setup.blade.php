{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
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
                    <dl class="row">
                        <dt class="col-sm-3">Dumping</dt>
                        <dd class="col-sm-9">{{$disposal->name}}</dd>
                        <dt class="col-sm-3">Tanggal</dt>
                        <dd class="col-sm-9">{{now()->format('d M Y')}}</dd>
                    </dl>
                    <hr/>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <select name="" id="" class="form-control" style="flex:1">
                                    <option value="2212">2212</option>
                                    <option value="2213">2213</option>
                                    <option value="2214">2214</option>
                                </select>
                                <button class="btn btn-secondary">
                                    Tambah Unit
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <br>
                            <br>
                            <table id="table__list-units" class="table table-sm" valign="center" style="vertical-align:center; text-align:center">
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
                                    @for($i=1; $i <= 10; $i++)
                                    <tr>
                                        <td>{{$i}}</td>
                                        <td><select name="" id="" class="form-control"><option value="ucok">Ucok</option></select></td>
                                        <td>2212</td>
                                        <td><input style="max-width:80px" value="0" class="" type="number" name="" id=""></td>
                                        <td><input style="max-width:80px" value="0" class="" type="number" name="" id=""></td>
                                        <td><input style="max-width:80px" value="0" class="" type="number" name="" id=""></td>
                                        <td><input style="max-width:80px" value="0" class="" type="number" name="" id=""></td>
                                        <td><select name="" id="" class="form-control"><option value="ucok">EXC1234</option></select></td>
                                        <td><select name="" id="" class="form-control"><option value="ucok">ASD</option></select></td>
                                        <td><select name="" id="" class="form-control"><option value="ucok">PIT 3 BLOK 4</option></select></td>
                                        <td><button class="btn btn-danger btn-sm"><i class="fa fa-close"></i></button></td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="text-right">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal__preview">
                            <i class="fa fa-eye"></i> Preview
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
@endpush

@endsection
