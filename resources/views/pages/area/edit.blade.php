@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('area.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">Edit Area {{$areas->name}}</h1>
            @include('components.alert')
            <div class="card">
                <form action="{{route('area.update', $areas->id)}}" method="POST">
                    @csrf
                    {{ method_field('PATCH') }}
                    <div class="card-body">
                        @include('components.alert-disposal')
                        <div class="form-group">
                            <label for="exampleInputPassword1">Nama</label>
                            <input type="text" name="name" value="{{old('name') ?: $areas->name}}" class="form-control @error('name') is-invalid @enderror " id="exampleInputPassword1" placeholder="Masukkan Nama">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Pilih Disposal</label>
                            <select name="disposal_id" id="" class="form-control @error('disposal_id') is-invalid @enderror ">
                                @foreach($disposals as $disposal)
                                <option value="{{$disposal->id}}" @if($disposal->id == $selected_disposal->id) selected @endif>{{$disposal->name}}</option>
                                @endforeach
                            </select>
                            @error('disposal_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Front Loading</label>
                                <input type="text" name="front_loading" value="{{$areas->front_loading}}" class="form-control @error('front_loading') is-invalid @enderror " id="exampleInputPassword1" placeholder="Masukkan Front Loading">
                                @error('front_loading')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Jarak</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control @error('distance') is-invalid @enderror " value="{{$areas->distance}}" name="distance" id="configuration_port" placeholder="Masukkan Jarak" value="">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">m</span>
                                        </div>
                                        @error('distance')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>   
                                </div>
                            </div>
                        </div>
                        <br>
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary" @if(\App\Models\Disposal::count() == 0) disabled @endif>Edit Area</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
