{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Master Front Loading')
@section('content')
<div class="container" id="page__setup">
    
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                
            </div>
            <div class="float-right">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modal__create">
                    <i class="fa fa-plus"></i> Tambah
                </button>
            </div>
            <h1 class="title">Front Loading</h1>
            <div class="card">
                <div class="card-body">
                    @include('components.alert-disposal')    

                    <div class="form-group">
                        <label for="">Pilih Disposal</label>
                        <select id="select_disposal" class="form-control">
                            @foreach($disposals as $disposal)
                            <option value="{{$disposal->id}}">{{$disposal->name}}</option>
                            @endforeach
                        </select>        
                    </div>

                    <i>Menampilkan front loading berdasarkan disposal <strong><span id="selected_disposal"></span></strong></i>
                    <br>
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__front_loading">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>PIT</th>
                                <th>BLOK</th>
                                <th>JARAK</th>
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

<div class="modal fade" id="modal__create" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Front Loading</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">PIT</label>
                        <input type="number" name="pit" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="">Blok</label>
                        <input type="number" name="blok" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Disposal</label>
                    <select name="disposal_id" id="" class="form-control" @if($disposals->count() == 0) disabled @endif>
                        @foreach($disposals as $disposal)
                        <option value="{{$disposal->id}}">{{$disposal->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Jarak</label>
                    <input type="number" name="distance" id="" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <button id="btn__create_front_loading" class="btn btn-primary" @if($disposals->count() == 0) disabled @endif>
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__edit" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Front Loading</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id">
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">PIT</label>
                        <input type="number" name="pit" class="form-control" disabled>
                    </div>
                    <div class="col-md-6">
                        <label for="">Blok</label>
                        <input type="number" name="blok" class="form-control" disabled>
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Disposal</label>
                    <select name="disposal_id" id="" class="form-control" @if($disposals->count() == 0) disabled @endif disabled>
                        @foreach($disposals as $disposal)
                        <option value="{{$disposal->id}}">{{$disposal->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="">Jarak</label>
                    <input type="number" name="distance" id="" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__edit_front_loading"><i class="fa fa-save"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__delete" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus <span id="detail_name"></span></h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Anda yakin akan menghapus ini ?
                <input type="hidden" name="id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" id="btn__delete_front_loading"><i class="fa fa-trash"></i> Hapus</button>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        var btnCreate = $('#btn__create_front_loading')
        var modalCreate = $('#modal__create')

        var btnEdit = $('#btn__edit_front_loading')
        var modalEdit = $('#modal__edit')

        var btnDelete = $('#btn__delete_front_loading')
        var modalDelete = $('#modal__delete')

        function createFrontLoading(){
            var btn = $(this)
            var attributes = {
                pit: modalCreate.find('input[name=pit]').val(),
                blok: modalCreate.find('input[name=blok]').val(),
                disposal_id: modalCreate.find('select[name=disposal_id]').val(),
                distance: modalCreate.find('input[name=distance]').val(),
            }
            
            btn.prop('disabled', true).find('i').removeClass('fa-plus').addClass('fa-spin fa-spinner')

            $.ajax({
                url: window.location.pathname,
                method: "POST",
                data: attributes,
                success: function(response){
                btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
                    modalCreate.modal('hide')
                    swal('Berhasil', response.message, 'success')
                    window.dtTable.ajax.reload()

                    modalCreate.find('input[name=pit]').val('')
                    modalCreate.find('input[name=blok]').val('')
                    modalCreate.find('select[name=disposal_id]').val('')
                    modalCreate.find('input[name=distance]').val('')
                },
                error: function(response){
                    btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        }

        function updateFrontLoading(){
            var btn = $(this)
            var attributes = {
                pit: modalEdit.find('input[name=pit]').val(),
                blok: modalEdit.find('input[name=blok]').val(),
                disposal_id: modalEdit.find('select[name=disposal_id]').val(),
                distance: modalEdit.find('input[name=distance]').val(),
            }

            btn.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner')
            $.ajax({
                url: window.location.pathname + '/' + modalEdit.find('input[name=id]').val(),
                method: "PATCH",
                data: attributes,
                success: function(response){
                    btn.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                    modalEdit.modal('hide')
                    swal('Berhasil', response.message, 'success')
                    window.dtTable.ajax.reload()

                    modalEdit.find('input[name=id]').val('')
                    modalEdit.find('input[name=pit]').val('')
                    modalEdit.find('input[name=blok]').val('')
                    modalEdit.find('select[name=disposal_id]').val('')
                    modalEdit.find('input[name=distance]').val('')
                },
                error: function(response){
                    btn.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                    swal('Gagal', response.message, 'error')
                    
                }
            })
        }

        function deleteFrontLoading(){
            var btn = $(this)
            btn.prop('disabled', true).find('i').removeClass('fa-plus').addClass('fa-spin fa-spinner')            
            $.ajax({
                url: window.location.pathname + '/' + modalEdit.find('input[name=id]').val(),
                method: 'DELETE',
                success: function(response){
                    btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
                    modalDelete.modal('hide')
                    swal('Berhasil', response.message, 'success')
                    window.dtTable.ajax.reload()
                },
                error: function(response){
                    btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
                    if(response.status == 500){
                        swal('Gagal', 'Anda tidak dapat menghapus data yang menjadi rujukan data lain.', 'error')
                        modalDelete.modal('hide')
                    }else{
                        swal('Gagal', response.message, 'error')
                    }
                }
            })
        }
        
        var renderAction = function(value,a, data){
            return `
                <button data-content='${JSON.stringify(data)}' data-toggle="modal" data-target="#modal__edit" class="btn__edit btn btn-primary btn-sm"><i class="fa fa-pencil"></i> Edit</button>
                <button data-content='${JSON.stringify(data)}' data-toggle="modal" data-target="#modal__delete" class="btn__delete btn btn-danger btn-sm"><i class="fa fa-trash"></i> Hapus</button>
            `
        }

        window.dtTable = $('#table__front_loading').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: {
                url: window.location.pathname,
                data: function(data){
                    data.disposal_id = $('#select_disposal').val()
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'pit' , name: 'pit'},
                { data: 'blok' , name: 'blok'},
                { data: 'distance' , name: 'distance'},
                { data: 'action' , render: renderAction, searchable: false},
            ]
        })

        window.dtTable.on('draw.dt', function(){
            $('#selected_disposal').html($('#select_disposal').find(':selected').html())
            $('.btn__edit').click(function(){
                var data = $(this).data('content')
                modalEdit.find('input[name=id]').val(data.id)
                modalEdit.find('input[name=pit]').val(data.pit)
                modalEdit.find('input[name=blok]').val(data.blok)
                modalEdit.find('input[name=distance]').val(data.distance)
                modalEdit.find('select[name=disposal_id]').val(data.disposal_id).trigger('change')
            })

            $('.btn__delete').click(function(){
                var data = $(this).data('content')
                modalEdit.find('input[name=id]').val(data.id)
                $('#detail_name').html('PIT ' + data.pit + ' BLOK ' + data.blok)
            })

        })
        
        btnCreate.click(createFrontLoading)
        btnEdit.click(updateFrontLoading)
        btnDelete.click(deleteFrontLoading)

        $('#select_disposal').on('change', function(){
            window.dtTable.ajax.reload()
        })
    })
</script>
@endpush

@endsection
