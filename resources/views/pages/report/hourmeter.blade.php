
@extends('layouts.app')
@section('title', 'Hourmeter')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Hourmeter</h1>
            <div class="card">
                <div class="card-body">
                    <div id="filter">
                        <div class="row">
                            <div class="col-md-4">
                                <table>
                                    <tr>
                                        <td>Date</td>
                                        <td>:</td>
                                        <td><input class="form-control" type="text" name="filter_date" id="filterDate"></td>
                                    </tr>
                                    <tr>
                                        <td>Shift</td>
                                        <td>:</td>
                                        <td>
                                            <select class="form-control" name="filter_shift" id="filterShift">
                                                <option value="">Semua</option>
                                                <option value="day">Day</option>
                                                <option value="night">Night</option>
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <br>
                        <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                        <button class="btn btn-primary" id="exportButton"><i class="fa fa-download"></i> Export</button>
                        

                    </div>  
                    <br>
                    <div class="table-responsive">
                        <table class="table display compact table-striped table-bordered" id="table__hourmeter">
                            <thead class="thead-dark">
                                <tr>
                                    <th>NO</th>
                                    <th>DATE</th>
                                    <th>SHIFT</th>
                                    <th>UNIT ID</th>
                                    <th>EMPLOYEE ID</th>
                                    <th>EMPLOYEE NAME</th>
                                    <th>HM START</th>
                                    <th>HM FINISH</th>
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
<script>
    jQuery(document).ready(function(){
        var filterButton = $('#filterButton')
        var exportButton = $('#exportButton')

        function getFilterValue(){
            return {
                date: $('#filterDate').val(),
                shift: $('#filterShift').val()
            }
        }
        
        
        window.dtTableHourmeter = $("#table__hourmeter").DataTable({
            processing: true,
            serverSide: true,
            scrollX : '100%',
            scrollCollapse: true,
            ajax: {
                url: window.location.pathname,
                data: function(data){
                    data.filters = getFilterValue()
                },
            },
            order: [[1, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'setup_date', name: 'setup_date'},
                { data: 'shift', name: 'shift'},
                { data: 'unit_id', name: 'unit_id'},
                { data: 'employee_id', name: 'employee_id'},
                { data: 'employee_name', name: 'employee_name'},
                { data: 'hm_start', name: 'hm_start'},
                { data: 'hm_finish', name: 'hm_finish'}
            ]
        })

        $('#filterDate').datepicker()

        filterButton.click(function(){
            window.dtTableHourmeter.ajax.reload()
        })
        
        exportButton.click(function(){
            var filter = getFilterValue()
            var url = window.location.pathname + '?export=true&date=' + filter.date + '&shift=' + filter.shift
            window.location.replace(url)
        })
    })
</script>
@endpush

@endsection
