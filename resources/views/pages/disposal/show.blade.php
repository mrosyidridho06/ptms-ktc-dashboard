@extends('layouts.app')
@section('title', 'Disposal ' . $disposal->name)
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
                <a href="{{route('disposal.edit', $disposal->id)}}" class="btn btn-primary"><i class="fa fa-pencil"></i> Edit</a>
            </div>
            <h1 class="title">{{$disposal->name}}</h1>
            
            <div class="card">
                @include('components.alert')
                <div class="card-body">
                    <div class="form-group">
                        <label for="exampleInputPassword1">Nama Disposal</label>
                        <input type="text" class="form-control" name="name" id="exampleInputPassword1" value="{{$disposal->name}}" placeholder="Masukkan Nama Disposal" readonly>
                    </div>

                    <h3>Konfigurasi</h3>

                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="exampleInputPassword1">Alamat IP</label>
                            <input type="text" class="form-control" name="ip_address" id="configuration_ip_address" placeholder="Masukkan IP Address" value="{{$disposal->ip_address}}" readonly>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputPassword1">PORT</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="port" id="configuration_port" placeholder="Masukkan Port" value="{{$disposal->port}}" readonly>
                                </div>   
                            </div>
                        </div>
                    </div>
                    Status Sync: {!!$disposal->status!!} 
                    @if(!$disposal->sync_status)
                    @include('components.buttons.sync-disposal')
                    @endif
                    <div id="connection_status"></div>
                    
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>

@push('header')
<style>
    .card-header.margin-balance {
        padding: 1.25rem !important
    }
</style>
@endpush
@push('footer')
<script src="{{asset('js/disposal.js')}}"></script>
@endpush

@endsection
