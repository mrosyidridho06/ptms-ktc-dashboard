@extends('layouts.app')
@section('title', 'List Setup')
@section('content')
<div class="container" id="page__select-disposal">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Pilih Disposal</h1>
            <div class="card">
                <div class="card-body">
                    @include('components.alert-disposal')
                    <select class="form-control" name="" id="input__disposal">
                        @foreach($disposals as $disposal)
                        <option value="{{$disposal->id}}">{{$disposal->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" id="btn__select_disposal" @if($disposals->count() == 0) disabled @endif>
                        Pilih
                    </button>
                </div>
            </div>

        </div>
    </div>
    <br>
    <br>
    <div class="card">
        <div class="card-header">
            List Setup
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Disposal</th>
                            <th>Shift</th>
                            <th>Supervisor</th>
                            <th>Foreman</th>
                            <th>Total Unit</th>
                            <th>Date</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($setups as $index => $setup)
                        <tr>
                            <td>{{$setups->firstItem() + $index}}</td>
                            <td>{{$setup->disposal->name}}</td>
                            <td>{{$setup->shift}}</td>
                            <td>{{$setup->supervisor->name}}</td>
                            <td>{{$setup->foreman->name}}</td>
                            <td>{{$setup->units()->count()}}</td>
                            <td>{{$setup->date}}</td>
                            <td>
                                <a href="{{route('haul-monitor.setup.detail', ['disposal' => $setup->disposal_id, 'setup_id' => $setup->id])}}" class="btn btn-sm btn-primary">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex">
                    <div class="mx-auto">
                        {{$setups->links('pagination::bootstrap-4')}}
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>


@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('js/haul-monitor.js')}}"></script>
@endpush

@endsection
