@php
$disabled = !$selected_area;
@endphp

@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('unit.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">Tambah Unit</h1>
            <div id="alert__component" class="alert alert-danger" style="display:none"></div>
            <div class="card">
                <form method="POST" action="{{route('unit.index')}}" id="create__unit">
                    @csrf
                    <div class="card-body">
                        @include('components.alert')

                        <h3>Area</h3>
                        <div class="form-group">
                            <select class="form-control" id="selectArea" name="area_id" placeholder="Masukkan ID Unit" @if(!$selected_area) disabled @endif>
                            @foreach($areas as $area)
                            <option value="{{$area->id}}" data-content="{{$area->toJson()}}" data-disposal="{{$area->disposal->toJson()}}" @if($area->id == $selected_area->id) selected @endif>{{$area->name}}</option>
                            @endforeach
                            </select>
                        </div>
                        @if($selected_area)
                        <div class="card" id="areaSelected">
                            <div class="card-body">
                                <h5 class="card-title" id="area_name">{{$selected_area->name ?? ''}}</h5>
                                <p class="card-text">
                                    <dl class="row">
                                        <dt class="col-sm-3">Disposal</dt>
                                        <dd class="col-sm-9" id="area_disposal">{{$selected_area->disposal->name ?? '-'}}</dd>
                                        <dt class="col-sm-3">Loading Point</dt>
                                        <dd class="col-sm-9" id="area_loading_point">{{$selected_area->front_loading ?? '-'}}</dd>
                                        <dt class="col-sm-3">Jarak</dt>
                                        <dd class="col-sm-9" id="area_distance">{{$selected_area->distance ?? '0'}} m</dd>
                                    </dl>
                                </p>
                            </div>
                            {{-- <input type="hidden" id="ip_address" value="{{$selected_area->disposal->ip_address}}">
                            <input type="hidden" id="port" value="{{$selected_area->disposal->port}}"> --}}
                        </div>
                        @else
                        <div class="alert alert-danger">
                            Silahkan Tambahkan Area Terlebih dahulu. <a class="btn btn-sm btn-primary" href="{{route('area.create')}}">Tambah Area</a>
                        </div>
                        @endif
                        <br>
                        <div class="form-group">
                            <label for="exampleInputEmail1">ID Tag</label>
                            <div class="input-group mb-3">
                                {{-- <input type="text" class="form-control" name="tag" id="scan_result" aria-describedby="emailHelp" placeholder="ID Tag"> --}}
                                @if(config('app.sync'))
                                <input type="text" class="form-control @error('tag') is-invalid @enderror" name="tag" id="scan_result" aria-describedby="emailHelp" placeholder="ID Tag" readonly>
                                <div class="input-group-prepend">
                                    <button class="btn btn-success" type="button" id="get_tag" disabled><i class="fa fa-qrcode"></i> SCAN TAG</button>
                                </div>
                                @else
                                <input type="text" class="form-control @error('tag') is-invalid @enderror" name="tag" id="scan_result" aria-describedby="emailHelp" placeholder="ID Tag">
                                @endif
                                @error('tag')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>                                      
                            <small id="scan_status" class="form-text text-muted">Klik tombol Scan Tag untuk mendapatkan id tag.</small>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">ID UNIT</label>
                                <input type="text" name="code" class="form-control input_scan @error('code') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan ID Unit">
                                @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Nama</label>
                                    <input type="text" name="name" class="form-control input_scan @error('name') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan Nama Unit">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Jenis</label>
                                <input type="text" name="type" class="form-control input_scan @error('type') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan Jenis Unit">

                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Produksi (BCM)</label>
                                    <input type="number" name="loaded" class="form-control input_scan @error('loaded') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan Muatan">

                                    @error('loaded')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- <div class="form-group">
                            <label for="exampleInputPassword1">Jenis</label>
                            <input type="text" name="type" class="form-control" id="exampleInputPassword1" placeholder="Masukkan ID Unit">
                        </div> --}}
                        <br>
                        <h4>Supir</h4>
                        <table id="table__list_shift" class="table">
                            @foreach (\App\Models\Shift::all() as $shift)
                            <tr>
                                <td>{{$shift->name}} <div class="pull-right"><b>{{$shift->start}}-{{$shift->end}}</b></div></td>
                                <td>:</td>
                                <td>
                                    <input class="form-control input_scan @error('supir_'.$shift->name) is-invalid @enderror" type="text" name="supir_{{$shift->name}}" id="" placeholder="Masukkan Nama Supir">
                                    @error('supir_'.$shift->name)
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </td>
                            </tr>
                            @endforeach
                        </table>
                        {{-- <div class="form-group">
                            <label for="exampleInputPassword1">Operator</label>
                            <input type="text" name="operator" class="form-control" id="exampleInputPassword1" placeholder="Masukkan ID Unit">
                        </div> --}}
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary" id="button_add_unit" @if($disabled) disabled @endif>Tambahkan Unit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('footer')
<script src="{{asset('js/unit.js')}}"></script>
@endpush
