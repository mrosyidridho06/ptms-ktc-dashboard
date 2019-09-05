@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('unit.create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Unit</a>
            </div>
            <h1 class="title">List Unit</h1>
            <div class="card">
                <div class="card-body">
                    @if(session('errors'))
                    <div class="alert alert-danger">
                        {{session('errors')}}
                    </div>
                    @endif
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{session('success')}}
                    </div>
                    @endif
                    <table class="table display compact table-striped" id="table__units">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>KODE TAG</th>
                                <th>KODE UNIT</th>
                                <th>NAMA UNIT</th>
                                <th>JENIS</th>
                                <th>SUPIR</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse($units as $index => $unit)
                            <tr>
                                <td>{{$units->firstItem()+$index}}</td>
                                <td>{{strtoupper($unit->tag)}}</td>
                                <td>{{$unit->name}}</td>    
                                <td>{{$unit->type}}</td>
                                <td>{{$unit->driver->name ?? ''}}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Pilih Aksi
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{route('unit.edit',$unit->id)}}"><i class="fa fa-pencil"></i> Edit</a>
                                            @if($unit->monitors()->exists())
                                            <a class="dropdown-item disabled" href="#" disabled><i class="fa fa-trash"></i> Hapus</a>
                                            @else
                                            <a class="dropdown-item delete_unit" href="#" data-toggle="modal" data-target="#modal_delete" data-id="{{$unit->id}}"><i class="fa fa-trash"></i> Hapus</a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center"><i class="fa fa-truck"></i> Unit belum ditambahkan</td>
                            </tr>
                            @endforelse --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" id="modal_delete">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Unit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Anda yakin akan menghapus Unit ini ?</p>
                <div class="alert alert-warning">
                    Pastikan Koneksi dengan disposal terhubung
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" onclick="event.preventDefault();
                document.getElementById('delete-form').submit();">Hapus</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form id="delete-form" action="{{ route('unit.index') }}" data-url="{{ route('unit.index') }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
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
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
{{-- <script src="{{asset('js/haul-monitor.js')}}"></script> --}}
<script src="{{asset('js/unit.js')}}"></script>
@endpush
@push('header')
<link rel="stylesheet" href="{{asset('css/jquery.dataTables.min.css')}}">
@endpush
@endsection
