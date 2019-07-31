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
                    <table id="table__areas" class="table display compact table-striped">
                        <thead class="thead-dark">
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
                            {{-- @forelse($areas as $index => $area)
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
                            @endforelse --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@push('footer')
<script src="{{asset('js/area.js')}}"></script>
<script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
@endpush
@push('header')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">
@endpush
@endsection
