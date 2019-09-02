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
            <h1 class="title">Edit Unit</h1>
            <div id="alert__component" class="alert alert-danger" style="display:none"></div>

            @include('components.alert')
            <div class="card">
                <form method="POST" action="{{route('unit.show', $unit->id)}}" id="edit__unit">
                    @csrf
                    @method('PATCH')
                    <div class="card-body">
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
                                <h5 class="card-title">{{$selected_area->name ?? ''}}</h5>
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
                                <input type="text" class="form-control" value="{{$unit->tag}}" name="tag" id="scan_result" aria-describedby="emailHelp" placeholder="ID Tag">
                            </div>                                      
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">ID UNIT</label>
                                <input type="text" name="code" class="form-control" id="exampleInputPassword1" placeholder="Masukkan ID Unit" value="{{$unit->code}}">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Nama</label>
                                    <input type="text" name="name" class="form-control" id="exampleInputPassword1" placeholder="Masukkan Nama Unit"  value="{{$unit->name}}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Jenis</label>
                                <input value="{{$unit->type}}" type="text" name="type" class="form-control input_scan @error('type') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan Jenis Unit">

                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Produksi (BCM)</label>
                                    <input type="number" value="{{$unit->loaded}}" name="loaded" class="form-control input_scan @error('loaded') is-invalid @enderror" id="exampleInputPassword1" placeholder="Masukkan Muatan">

                                    @error('loaded')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- <div class="form-group">
                            <label for="exampleInputPassword1">Operator</label>
                            <input type="text" name="operator" class="form-control" id="exampleInputPassword1" placeholder="Masukkan ID Unit">
                        </div> --}}
                        <h4>Supir</h4>
                        <table id="table__list_shift" class="table">
                            @foreach (\App\Models\Shift::all() as $shift)
                            <tr>
                                <td>{{$shift->name}} <div class="pull-right"><b>{{$shift->start}}-{{$shift->end}}</b></div></td>
                                <td>:</td>
                                <td>
                                    <input value="{{$unit->{'driver'.$shift->name}->name}}" class="form-control input_scan @error('supir_'.$shift->name) is-invalid @enderror" type="text" name="supir_{{$shift->name}}" id="" placeholder="Masukkan Nama Supir">
                                    @error('supir_'.$shift->name)
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary" id="button_edit_unit" @if($disabled) disabled @endif>Simpan</button>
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
