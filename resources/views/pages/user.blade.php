@extends('layouts.app')
@section('title', 'User')
@section('content')
<div class="container" id="page__select-disposal">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modal__create"><i class="fa fa-plus"></i> Tambah User</button>
            </div>
            <h1 class="title">User</h1>
            @if(session("success"))
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> {!!session('success')!!}
            </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <table id="table__user" class="table display compact table-striped table-bordered table-sm">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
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
                <h5 class="modal-title">Tambah User</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form__create">
                    <div class="form-group">
                        <label for="">Role</label>
                        <select name="role" id="" class="form-control">
                            @foreach($roles as $role)
                            <option value="{{$role->name}}">{{$role->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">Nama</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="text" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Konfirmasi Password</label>
                        <input type="password" name="c_password" class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__create"><i class="fa fa-plus"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__edit" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id">
                <div class="form-group">
                    <label for="">Nama</label>
                    <input type="text" name="name" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Username</label>
                    <input type="text" name="username" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Email</label>
                    <input type="text" name="email" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__update"><i class="fa fa-save"></i> Simpan</button>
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
                Anda yakin akan menghapus user ini ?
                <input type="hidden" name="id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" id="btn__delete"><i class="fa fa-trash"></i> Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush

@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        window.dtTable = $('#table__user').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: {
                url: window.location.pathname + '/_index',
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'name' , name: 'name'},
                { data: 'username' , name: 'username'},
                { data: 'email' , name: 'email'},
                { data: 'role' , name: 'role'},
                { data: 'action', searchable: false, orderable: false},
            ]
        })

        var modalCreate = $('#modal__create')
        var modalEdit = $('#modal__edit')
        var modalDelete = $('#modal__delete')
        
        window.dtTable.on('draw.dt', function(){
            $('.btn_edit').click(function(){
                var index = $(this).closest('tr').index()
                var row = window.dtTable.row(index)
                var data = row.data()
                console.log("TCL: data", data)

                modalEdit.find('input[name=id]').val(data.id)
                modalEdit.find('input[name=name]').val(data.name)
                modalEdit.find('input[name=username]').val(data.username)
                modalEdit.find('input[name=email]').val(data.email)
            })

            $('.btn_delete').click(function(){
                var index = $(this).closest('tr').index()
                var row = window.dtTable.row(index)
                var data = row.data()
                modalDelete.find('input[name=id]').val(data.id)
            })
        })

        $('#btn__create').click(function(){
            var btn = $(this)
            btn.prop('disabled', true).find('i').addClass('fa-spin fa-spinner').removeClass('fa-plus');

            $.ajax({
                url: window.location.pathname,
                method: 'POST',
                data: {
                    name: modalCreate.find('input[name=name]').val(),
                    username: modalCreate.find('input[name=username]').val(),
                    email: modalCreate.find('input[name=email]').val(),
                    password: modalCreate.find('input[name=password]').val(),
                    c_password: modalCreate.find('input[name=c_password]').val(),
                    role: modalCreate.find('select[name=role]').val()
                },
                success: function(response){
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-plus')
                    swal("Berhasil", response.message, 'success')
                    window.dtTable.ajax.reload()
                    modalCreate.modal('hide')
                    $('#form__create').trigger('reset')
                },
                error: function(response){
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-plus')
                    var message = response.responseJSON
                    console.log("TCL: message", message)
                    if(response.status == 422){
                        swal("Gagal", Object.keys(message).map((index) => message[index].join(' ')).join(''), 'error')
                    }else if(response.responseJSON.message){
                        swal('Gagal', response.responseJSON.message, 'error')
                    }
                }
            })
        })
        
        $('#btn__update').click(function(){
            var btn = $(this)
            btn.prop('disabled', true).find('i').addClass('fa-spin fa-spinner').removeClass('fa-save');
            $.ajax({
                url: window.location.pathname + '/' + modalEdit.find('input[name=id]').val(),
                method: 'PATCH',
                data: {
                    name: modalEdit.find('input[name=name]').val(),
                    username: modalEdit.find('input[name=username]').val(),
                    email: modalEdit.find('input[name=email]').val(),
                },
                success: function(response){
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-save')
                    swal("Berhasil", response.message, 'success')
                    window.dtTable.ajax.reload()
                    modalEdit.modal('hide')
                },
                error: function(response){
                    console.log("TCL: response", response)
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-save')
                    console.log("TCL: response", response.responseJSON)
                    var message = response.responseJSON
                    console.log("TCL: message", message)
                    if(response.status == 422){
                        swal("Gagal", Object.keys(message).map((index) => message[index].join(' ')).join(''), 'error')
                    }else if(response.responseJSON.message){
                        swal('Gagal', response.responseJSON.message, 'error')
                    }
                }
            })
        })

        $('#btn__delete').click(function(){
            var btn = $(this)
            btn.prop('disabled', true).find('i').addClass('fa-spin fa-spinner').removeClass('fa-trash');
            $.ajax({
                url: window.location.pathname + '/' + modalDelete.find('input[name=id]').val(),
                method: 'DELETE',
                success: function(response){
                    modalDelete.modal('hide')
                    window.dtTable.ajax.reload()
                    swal('Berhasil', response.message, 'success')
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                },
                error: function(response){
                    btn.prop('disabled', false).find('i').removeClass('fa-spin fa-spinner').addClass('fa-trash');
                    if(response.responseJSON.message){
                        swal('Gagal', response.responseJSON.message, 'error')
                    }else{
                        swal('Gagal', response.responseJSON, 'error')
                    }
                }
            })
        })
    })
</script>
@endpush