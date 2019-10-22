{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Daily')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Daily</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <form action="">
                                <table class="w-100">
                                    <tr>
                                        <td>Date</td>
                                        <td>:</td>
                                        <td><input id="filterDate" type="text" name="date" id="" class="form-control"></td>
                                    </tr>
                                    <tr>
                                        <td>Disposal</td>
                                        <td>:</td>
                                        <td>
                                            <select id="filterDisposal" name="disposal" id="" class="form-control">
                                                <option value=""></option>
                                                @foreach($disposals as $disposal)
                                                <option value="{{$disposal->id}}" data-content="{{$disposal->toJson()}}" {{$disposal->id == request()->query('disposal') ? 'selected' : ''}}>{{$disposal->name}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                <br>
                                <button type="submit" class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                                <a href="{{route('report.record-daily')}}" class="btn btn-secondary"> Reset</a>
                            </form>
                        </div>
                    </div>
                    <br>
                    {{-- <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="xlsx"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button> --}}
                    {{-- <div class="float-right"> --}}
                        {{-- <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button> --}}
                    {{-- </div>   --}}
                    <table class="table table-sm display compact table-striped table-bordered" id="table__report-daily">
                        <thead class="thead-dark">
                            <tr>
                                <th>NO</th>
                                <th>TANGGAL</th>
                                <th>TOTAL HAULER</th>
                                <th>TOTAL RITASE</th>
                                <th>TOTAL PRODUCTION</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $i => $d)
                            <tr>
                                <td>{{$i + 1}}</td>
                                <td>{{$d->date}}</td>
                                <td>{{$d->total_units}}</td>
                                <td>{{$d->total_ritasi}}</td>
                                <td>{{$d->total_production}}</td>
                                <td><a href="{{route('report.record-daily.detail', [$d->date, 'produksi'])}}" class="btn btn-sm btn-primary">Detail</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <td colspan="19">
                                    <div class="row">
                                        <div class="col-md-4">
                                            Total Ritasi: <input type="text" name="" id="totalRitasi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Total Production: <input type="text" name="" id="totalProduksi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Avg. Distance: <input type="text" name="" id="totalDistance" disabled>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tfoot> --}}
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('/css/fixedHeader.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
<script src="{{asset('js/laporan.js')}}"></script>
<script>
    $('#filterDisposal').select2({
        width:'100%',
        minimumInputLength: -1,
        placeholder: 'Semua'
    })
</script>
@endpush

@endsection
