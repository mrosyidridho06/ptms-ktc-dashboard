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
                                        <td><input id="filterDate__daily" type="text" name="date" id="" class="form-control"></td>
                                    </tr>
                                    <tr>
                                        <td>Disposal</td>
                                        <td>:</td>
                                        <td>
                                            <select id="filterDisposal" name="disposal" id="" class="form-control">
                                                @foreach($disposals as $disposal)
                                                <option value="{{$disposal->id}}" data-content="{{$disposal->toJson()}}" {{$disposal->id == $selected_disposal->id ? 'selected' : ''}}>{{$disposal->name}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                <br>
                                <button type="button" class="btn btn-primary" id="filterButtonDaily"><i class="fa fa-search"></i> Filter</button>
                                <a href="{{route('report.record-daily')}}" class="btn btn-secondary"> Reset</a>
                            </form>
                        </div>
                    </div>
                    <br>
                    <div>
                    {{-- Menampilkan berdasarkan disposal <strong>{{$selected_disposal->name}}</strong>@if($selected_date) dan tanggal <strong>{{$selected_date[0]->format('d-m-Y')}}</strong> - <strong>{{$selected_date[1]->format('d-m-Y')}}</strong> @endif --}}
                    Menampilkan berdasarkan disposal <strong>{{$selected_disposal->name}}</strong> dan tanggal <strong id="selected_date"></strong>
                    </div>
                    <br/>
                    {{-- <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="xlsx"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button> --}}
                    {{-- <div class="float-right"> --}}
                        {{-- <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button> --}}
                    {{-- </div>   --}}
                    <table class="table table-sm display compact table-striped table-bordered {{-- table-responsive --}}" id="table__report-daily">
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
                            {{-- @foreach($data as $i => $d)
                            <tr>
                                <td>{{$i + 1}}</td>
                                <td>{{$d->date}}</td>
                                <td>{{$d->total_units}}</td>
                                <td>{{$d->total_ritasi}}</td>
                                <td>{{$d->total_production}}</td>
                                <td><a href="{{route('report.record-daily.detail', [$d->date, 'produksi', $selected_disposal->id])}}" class="btn btn-sm btn-primary">Detail</a></td>
                            </tr>
                            @endforeach --}}
                        </tbody>
                    </table>
                    {{-- <div class="d-flex justify-content-center">
                        {{$data->links()}}
                    </div> --}}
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
{{-- <script src="{{asset('js/laporan.js')}}"></script> --}}
<script>
    $('#filterDisposal').select2({
        width:'100%',
        minimumInputLength: -1,
        placeholder: 'Semua'
    })

    function _handleCreateReportDaily(){
        var filterButton = $('#filterButtonDaily')
        
        var startDate = new Date()
        startDate.setDate(startDate.getDate() - 6)
        var endDate = new Date()
        $('#filterDate__daily').daterangepicker({
            startDate: startDate,
            endDate: endDate,
            locale: {
                format: 'MM/DD/YYYY'
            },
        }).val(startDate.toLocaleDateString('en-US') + " - " + endDate.toLocaleDateString('en-US'))

        $('#selected_date').text(startDate.toLocaleDateString('en-US') + ' - ' + endDate.toLocaleDateString('en-US'))

        function getFilterValueReportDaily() {
            return {
                date: $('#filterDate__daily').val(),
                disposal: $('#filterDisposal').val()
            }
        }

        window.dtTableDailyOutside = $('#table__report-daily').DataTable({
            processing: true,
            "searching": false,
            "ordering": false,
            "lengthChange": false,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: {
                url: '/report/daily',
                data: function(data){
                    console.log(data)
                    data.filters = getFilterValueReportDaily()
                },
            },
            order: [
                [1, 'desc'],
            ],
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                {data: 'date', name: 'date'},
                {data: 'total_units', name: 'total_units'},
                {data: 'total_ritasi', name: 'total_ritasi'},
                {data: 'total_production', name: 'total_production'},
                {data: 'action', name: 'action'}
            ]
        })

        filterButton.click(function(){
            window.dtTableDailyOutside.ajax.reload()
        })
    }

    $(document).ready(function(){
        _handleCreateReportDaily()
    })
    
</script>
@endpush

@endsection
