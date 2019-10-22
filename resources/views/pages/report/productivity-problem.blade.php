
@extends('layouts.app')
@section('title', 'Productivity Problem')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Productivity Problem</h1>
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
                        {{-- <div class="float-right">
                            <button class="btn btn-primary" data-target="#modal__create" data-toggle="modal"><i class="fa fa-plus"></i> Tambah Data</button>
                            <br>
                        </div> --}}
                        

                    </div>  
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__productivityProblem">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Jam Awal</th>
                                <th>Jam Akhir</th>
                                <th>Shift</th>
                                <th>Houler</th>
                                <th>Problem</th>
                                <th>Note</th>
                                <th>Tanggal</th>
                                <th>#</th>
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
<!-- Modal -->
<div class="modal fade" id="modal__create" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailRitasiLabel">Tambah Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Problem</label>
                    <select name="problem_id" class="form-control">
                        @foreach($problems as $problem)
                        <option value="{{$problem->id}}">{{$problem->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Houler</label>
                    <select name="houler_id" class="form-control">
                        @foreach($houlers as $houler)
                        <option value="{{$houler->id}}">{{$houler->id}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Jam Awal</label>
                        <input type="text" name="hour_awal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="">Jam Akhir</label>
                        <input type="text"  name="hour_akhir" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Catatan</label>
                    <textarea class="form-control" name="note" id="" ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__create">Tambah</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__edit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailRitasiLabel">Edit Problem</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" class="form-control">
                <div class="form-group">
                    <label for="">Problem</label>
                    <select name="problem_id" class="form-control">
                        @foreach($problems as $problem)
                        <option value="{{$problem->id}}">{{$problem->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Houler</label>
                    <select name="houler_id" class="form-control">
                        @foreach($houlers as $houler)
                        <option value="{{$houler->id}}">{{$houler->id}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Jam Awal</label>
                        <input type="text" name="hour_awal" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="">Jam Akhir</label>
                        <input type="text"  name="hour_akhir" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Catatan</label>
                    <textarea class="form-control" name="note" id="" ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__save">Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__delete" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailRitasiLabel">Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id">
                Anda yakin akan menghapus ini ?
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__delete">Hapus</button>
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
        var modalEdit = $('#modal__edit')
        var modalCreate = $('#modal__create')
        var modalDelete = $('#modal__delete')
        var filterButton = $('#filterButton')

        function getFilterValue(){
            return {
                date: $('#filterDate').val(),
                shift: $('#filterShift').val()
            }
        }
        
        window.dtTableProductivity = $("#table__productivityProblem").DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: {
                url: window.location.pathname,
                data: function(data){
                    data.filters = getFilterValue()
                },
            },
            order: [[1, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'hour_awal', name: 'hour_awal'},
                { data: 'hour_akhir', name: 'hour_akhir'},
                { data: 'shift', name: 'shift'},
                { data: 'houler_id', name: 'houler_id'},
                { data: 'problem.name', name: 'problem.name'},
                { data: 'note', name: 'note'},
                { data: 'created_at', name: 'created_at'},
                { data: 'action', name: 'action'},
            ]
        }).on('draw.dt', function(){
            $('.btn_edit').click(function(){
                var tr = $(this).closest('tr');
                var data = window.dtTableProductivity.row(tr).data()
                modalEdit.find('input[name=id]').val(data.id)
                modalEdit.find('select[name=problem_id]').val(data.problem_id).trigger('change')
                modalEdit.find('select[name=houler_id]').val(data.houler_id).trigger('change')
                modalEdit.find('input[name=hour_awal]').val(data.hour_awal)
                modalEdit.find('input[name=hour_akhir]').val(data.hour_akhir)
                modalEdit.find('textarea[name=note]').val(data.note)
            })

            $('.btn_delete').click(function(){
                var tr = $(this).closest('tr');
                var data = window.dtTableProductivity.row(tr).data()
                modalDelete.find('input[name=id]').val(data.id)
            })
        });

        $('#filterDate').datepicker()

        filterButton.click(function(){
            window.dtTableProductivity.ajax.reload()
        })
        
        function getAttribute(modal){
            return {
                hour_awal: modal.find('input[name=hour_awal]').val(),
                hour_akhir: modal.find('input[name=hour_akhir]').val(),
                houler_id: modal.find('select[name=houler_id]').val(),
                problem_id: modal.find('select[name=problem_id]').val(),
                note: modal.find('textarea[name=note]').val(),
            }
        }
        
        $('#btn__create').click(function(){
            $.ajax({
                url: window.location.pathname,
                method: 'POST',
                data: getAttribute(modalCreate),
                success: function(response){
                    swal('Berhasil', response.message, 'success')
                    window.location.reload()
                },
                error: function(response){
                    console.log("TCL: response", response.responseJSON)
                    if(typeof response.responseJSON.message == 'string'){
                        swal('Gagal', response.responseJSON.message, 'error')
                    }else{
                        swal('Gagal', Object.values(response.responseJSON.message).map(function(key){ return key.join()}).join(), 'error')
                    }
                }
            })
        })

        $('#btn__save').click(function(){
            var id = modalEdit.find('input[name=id]').val()
            $.ajax({
                url: window.location.pathname + '/' + id,
                method: 'PATCH',
                data: getAttribute(modalEdit),
                success: function(response){
                    swal('Berhasil', response.message, 'success')
                    modalEdit.modal('hide')
                    dtTableProductivity.ajax.reload()
                },
                error: function(response){
                    console.log("TCL: response", response.responseJSON)
                    if(typeof response.responseJSON.message == 'string'){
                        swal('Gagal', response.responseJSON.message, 'error')
                    }else{
                        swal('Gagal', Object.values(response.responseJSON.message).map(function(key){ return key.join()}).join(), 'error')
                    }
                }
            })

            $('#btn__delete').click(function(){
                var id = modalDelete.find('input[name=id]').val()
                console.log("TCL: id", id)
                $.ajax({
                    url: window.location.pathname + '/' + id,
                    method: 'DELETE',
                    success: function(response){
                        swal('Berhasil', response.message, 'success')
                        modalDelete.modal('hide')
                        dtTableProductivity.ajax.reload()
                    },
                    error: function(response){
                        console.log("TCL: response", response)
                        swal('Gagal', response.responseJSON.message, 'error')                        
                    }
                })
            })
        })
    })
</script>
@endpush

@endsection
