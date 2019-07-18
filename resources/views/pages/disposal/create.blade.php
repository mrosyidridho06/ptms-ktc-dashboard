@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">Tambah Disposal</h1>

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
                <form action="{{route('disposal.index')}}" method="POST" id="create_disposal">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Nama Disposal</label>
                            <input type="text" class="form-control" name="name" id="exampleInputPassword1" placeholder="Masukkan Nama Disposal">
                        </div>

                        <h3>Konfigurasi</h3>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="exampleInputPassword1">Alamat IP</label>
                                <input type="text" class="form-control" name="ip_address" id="configuration_ip_address" placeholder="Masukkan IP Address">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputPassword1">PORT</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="port" id="configuration_port" placeholder="Masukkan Port" value="80">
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
                            <button type="submit" class="btn btn-primary" id="add_disposal">Tambahkan Disposal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.css" integrity="sha256-IvM9nJf/b5l2RoebiFno92E5ONttVyaEEsdemDC6iQA=" crossorigin="anonymous" />
<style>
    .card-header.margin-balance {
        padding: 1.25rem !important
    }
</style>
@endpush
@push('footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js" integrity="sha256-xKeoJ50pzbUGkpQxDYHD7o7hxe0LaOGeguUidbq6vis=" crossorigin="anonymous"></script>
<script src="{{asset('js/disposal.js')}}"></script>
<script>

    document.addEventListener('DOMContentLoaded', function(){ 
        var ctx = document.getElementById('myChart');
        var data = {
            labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
            datasets: [{
                label: '# of Votes',
                data: [12, 19, 3, 5, 2, 3],
                borderWidth: 1
            }]
        }

        var options = {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }

        var chart = new Chart(ctx, {
            type: 'line',
            data: data,
            options: options
        });
        console.log("TCL: chart", chart)
        console.log('loaded')
        var socket = io.connect('http://localhost:5000', {secure: true})
        socket.on('connect', function(){
            console.log('connected')
        })
    }, false);
</script>
@endpush

@endsection
