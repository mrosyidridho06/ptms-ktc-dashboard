@extends('layouts.app')
@section('title', 'Tambah Disposal')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">Tambah Disposal</h1>

            @include('components.alert')
            
            <div class="card">
                <form action="{{route('disposal.index')}}" method="POST" id="create_disposal">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Nama Disposal</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="exampleInputPassword1" placeholder="Masukkan Nama Disposal">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <h3>Konfigurasi</h3>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Alamat IP</label>
                                <input type="text" class="form-control @error('ip_address') is-invalid @enderror" name="ip_address" id="configuration_ip_address" placeholder="Masukkan IP Address">
                                @error('ip_address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">PORT</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control @error('port') is-invalid @enderror" name="port" id="configuration_port" placeholder="Masukkan Port" value="5000">
                                        @error('port')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>   
                                </div>
                            </div>
                        </div>
                        <div id="connection_status"></div>
                        
                        <br>
                    </div>
                    <div class="card-footer">
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary" id="add_disposal">Tambahkan Disposal</button>
                        </div>
                    </div>
                </form>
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
