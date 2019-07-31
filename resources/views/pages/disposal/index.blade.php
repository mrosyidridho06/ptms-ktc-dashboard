{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Disposal</a>
            </div>
            <h1 class="title">List Disposal</h1>
            @if(session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>
            @endif
            @if(session('errors'))
            <div class="alert alert-danger">
                {{session('errors')}}
            </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <table class="table table-hover" id="table__disposals">
                        <thead class="thead-dark">
                            <tr>
                                <th>NO</th>
                                <th>NAMA DISPOSAL</th>
                                <th>IP:PORT</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse($disposals as $index => $disposal)
                            <tr>
                                <td>{{$disposals->firstItem() + $index}}</td>
                                <td>{{$disposal->name}}</td>
                                <td>{{$disposal->ip_address}}:{{$disposal->port}}</td>
                                <td>{!!$disposal->status!!}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Pilih Aksi
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{route('disposal.show', $disposal->id)}}"><i class="fa fa-eye"></i> Detail</a>
                                            <a class="dropdown-item" href="{{route('disposal.edit', $disposal->id)}}"><i class="fa fa-pencil"></i> Edit</a>
                                            @if($disposal->isdeleteable)
                                            <a class="dropdown-item delete_disposal" href="#" data-toggle="modal" data-target="#modal_delete" data-id="{{$disposal->id}}"><i class="fa fa-trash"></i> Hapus</a>
                                            @else
                                            <a class="dropdown-item disabled" href="#"><i class="fa fa-trash"></i> Hapus</a>
                                            @endif
                                            <a class="dropdown-item" href="{{route('area.create', ['disposal' => $disposal->id])}}"><i class="fa fa-bandcamp"></i> Tambahkan ke area</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Disposal belum ditambahkan
                                </td>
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
            <h5 class="modal-title">Hapus Disposal</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>Anda yakin akan menghapus disposal ini ?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" onclick="event.preventDefault();
            document.getElementById('delete-form').submit();">Hapus</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <form id="delete-form" action="{{ route('disposal.index') }}" data-url="{{ route('disposal.index') }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
        </div>
    </div>
</div>
@push('footer')
<script src="{{asset('js/disposal.js')}}"></script>
<script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
@endpush
@push('header')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">
@endpush
@endsection
