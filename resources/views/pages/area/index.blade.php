{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('area.create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Area</a>
            </div>
            <h1 class="title">List Area</h1>
            <div class="card">
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA</th>
                                <th>DISPOSAL</th>
                                <th>LOADING POINT</th>
                                <th>JARAK</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($areas as $index => $area)
                            <tr>
                                <td>{{$areas->firstItem() + $index}}</td>
                                <td>{{$area->name}}</td>
                                <td>{{$area->disposal->name}}</td>
                                <td>{{$area->front_loading}}</td>
                                <td>{{$area->distance}} m</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Pilih Aksi
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{route('unit.create', ['area' => $area->id])}}"><i class="fa fa-truck"></i> Tambah Unit</a>
                                            <a class="dropdown-item" href="{{ route('unit.edit', $area->id) }}"><i class="fa fa-pencil"></i> Edit</a>
                                            <form method="POST" id="delete-form-{{ $area->id }}" action="{{ route('area.destroy', $area->id) }}" style="display: none">
                                                {{ csrf_field() }} {{ method_field('DELETE') }}
                                            </form>
                                            <a class="dropdown-item delete_area" onclick="
                                            if(confirm('Are you sure, want to delete {{ $area->name }}')) {
                                                event.preventDefault(); document.getElementById('delete-form-{{ $area->id }}').submit();
                                            } else {
                                                event.preventDefault();
                                            }
                                            "  data-id="{{$area->id}}"><i class="fa fa-trash"></i> Hapus</a>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Area belum ditambahkan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
