{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Disposal')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('disposal.create')}}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Disposal</a>
            </div>
            <h1 class="title">List Disposal</h1>
            @include('components.alert')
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
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
@endpush
@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@endsection
