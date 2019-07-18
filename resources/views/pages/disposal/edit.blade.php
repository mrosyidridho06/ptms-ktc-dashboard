@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">Edit {{$disposal->name}}</h1>

            @if(session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger">
                {{session('error')}}
            </div>
            @endif
            
            <div class="card">
                <form action="{{route('disposal.show', $disposal->id)}}" method="POST" id="create_disposal">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Nama Disposal</label>
                            <input type="text" class="form-control" name="name" id="exampleInputPassword1" placeholder="Masukkan Nama Disposal" value="{{$disposal->name}}">
                        </div>

                        <h3>Konfigurasi</h3>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Alamat IP</label>
                                <input type="text" class="form-control" name="ip_address" id="configuration_ip_address" placeholder="Masukkan IP Address" value="{{$disposal->ip_address}}">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">PORT</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="port" id="configuration_port" placeholder="Masukkan Port" value="{{$disposal->port}}">
                                        {{-- <div class="input-group-prepend">
                                            <button type="button" class="btn btn-success" id="do_connect"><i class="fa fa-plug"></i> Connect</button>
                                        </div> --}}
                                    </div>   
                                </div>
                            </div>
                        </div>
                        <div id="connection_status"></div>
                        
                        <br>
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary" id="add_disposal">Perbarui Disposal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('footer')
<script src="{{asset('js/disposal.js')}}"></script>
@endpush

@endsection
