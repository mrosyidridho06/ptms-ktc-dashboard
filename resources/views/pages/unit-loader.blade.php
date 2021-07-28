@extends('layouts.app')
@section('title', 'Master Unit Loader')
@section('content')
<div class="container" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                
            </div>
            <div class="float-right">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modal__create">
                    <i class="fa fa-plus"></i> Tambah Unit
                </button>
                <button data-toggle="modal" data-target="#modal__import" class="btn btn-secondary">
                    <i class="fa fa-upload"></i> Import Unit
                </button>
            </div>
            <h1 class="title">Unit Loader</h1>
            @include('components.alert')
            <div class="card">
                <div class="card-body">
                    <table class="table display compact table-striped table-bordered" id="table__unit-loaders">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>ID EXC</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Action</th>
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Unit Loader</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="idExc">ID EXC</label>
                    <input type="number" name="id_exc" id="" class="form-control">
                </div>
                <div class="form-group">
                    <label for="idExc">Brand</label>
                    <input type="text" name="brand" id="" class="form-control typeahead_brands">
                </div>
                <div class="form-group">
                    <label for="idExc">Model</label>
                    <div class="typeahead_wrapper">
                        <input type="text" name="model" id="" class="form-control typeahead_models">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-close" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__create_loader">Tambah</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__import" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Unit</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">File</label>
                        <input type="file" name="file" id="" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{asset('format_import_unit_loader.xlsx')}}" class="btn btn-secondary"><i class="fa fa-download"></i> Download Format</a>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__edit" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Unit Loader</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="idExc">ID EXC</label>
                    <input type="number" name="id_exc" id="" class="form-control">
                </div>
                <div class="form-group">
                    <label for="idExc">Brand</label>
                    <input type="text" name="brand" id="" class="form-control typeahead_brands">
                </div>
                <div class="form-group">
                    <label for="idExc">Model</label>
                    <div class="typeahead_wrapper">
                        <input type="text" name="model" id="" class="form-control typeahead_models">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-close" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__edit_loader">Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__delete" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus <span id="detail_name"></span></h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_exc" id="" class="form-control">
                Anda yakin akan menghapus ini?
            </div>
            <div class="modal-footer">
                <button class="btn btn-close" data-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" id="btn__delete_loader">Hapus</button>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('/js/typeahead.bundle.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        var btnCreate = $('#btn__create_loader')
        var modalCreate = $('#modal__create')

        var btnEdit = $('#btn__edit_loader')
        var modalEdit = $('#modal__edit')

        var btnDelete = $('#btn__delete_loader')
        var modalDelete = $('#modal__delete')

        var renderAction = function(value, a, data){
            return `
                <button data-toggle="modal" data-target="#modal__edit" data-content='${JSON.stringify(data)}' class="btn__edit btn btn-sm btn-primary"><i class="fa fa-pencil"></i> Edit</button>
                <button data-toggle="modal" data-target="#modal__delete" data-content='${JSON.stringify(data)}' class="btn__delete btn btn-sm btn-danger"><i class="fa fa-trash"></i> Hapus</button>
            `
        }
        
        window.dtTable = $('#table__unit-loaders').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: window.location.pathname,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'id_exc', name: 'id_exc' },
                { data: 'brand', name: 'brand' },
                { data: 'model.name', name: 'model.name' },
                { data: 'action', render: renderAction, orderable: false, searchable: false}
            ]
        })

        window.dtTable.on('draw.dt', function(){
            $('.btn__edit').click(function(){
                var data = $(this).data('content')
                modalEdit.find('input[name=id_exc]').val(data.id_exc)
                modalEdit.find('input[name=brand]').val(data.brand)
                modalEdit.find('input[name=model]').val(data.model.name)
            })

            $('.btn__delete').click(function(){
                var data= $(this).data('content')
                modalDelete.find('input[name=id_exc]').val(data.id_exc)
                $('#detail_name').html(data.id_exc)
            })
        })


        function createLoader(){
            var attributes = {
                id_exc: modalCreate.find('input[name=id_exc]').val(),
                brand: modalCreate.find('input[name=brand]').val(),
                model: modalCreate.find('input[name=model]').val()
            }
            var isEmpty = false;
            Object.keys(attributes).map(function(key){
                if(attributes[key] == ''){
                    isEmpty = true
                }
            })

            if(isEmpty){
                return alert('Silahkan isi form inputan')
            }

            $.ajax({
                url: window.location.pathname,
                method: 'POST',
                data: attributes,
                success: function(response){
                    modalCreate.modal('hide')
                    window.dtTable.ajax.reload()

                    modalCreate.find('input[name=id_exc]').val('')
                    modalCreate.find('input[name=brand]').val('')
                    modalCreate.find('input[name=model]').val('')
                    swal("Berhasil", response.message, "success");
                },
                error: function(error){
                    if(error.status === 422){
                        var errors = error.responseJSON.errors
                        var messages = Object.keys(errors).map(function(attribute){
                            return errors[attribute]
                        })

                        swal('Gagal', messages[0].join(''), 'error')
                        
                    }
                }
            })
        }

        function updateLoader() {
            var attributes = {
                id_exc: modalEdit.find('input[name=id_exc]').val(),
                brand: modalEdit.find('input[name=brand]').val(),
                model: modalEdit.find('input[name=model]').val()
            }
            var isEmpty = false;
            Object.keys(attributes).map(function(key){
                if(attributes[key] == ''){
                    isEmpty = true
                }
            })

            if(isEmpty){
                return alert('Silahkan isi form inputan')
            }


            $.ajax({
                url: window.location.pathname + '/'  + attributes.id_exc,
                method: 'PATCH',
                data: attributes,
                success: function(response){
                    modalEdit.modal('hide')
                    swal("Berhasil", response.message, "success");
                    window.dtTable.ajax.reload()
                }
            })
        }

        function deleteLoader() {
            $.ajax({
                url: window.location.pathname + '/' + modalDelete.find('input[name=id_exc]').val(),
                method: 'DELETE',
                success: function(response) {
                    modalDelete.modal('hide')
                    swal("Berhasil", response.message, "success");
                    window.dtTable.ajax.reload()                    
                },
                error: function(error){
                    if(error.status == 500){
                        swal('Gagal', 'Anda tidak dapat menghapus data yang menjadi rujukan data lain.', 'error')
                        modalDelete.modal('hide')
                    }
                }
            })
        }
        
        btnCreate.click(createLoader)
        btnEdit.click(updateLoader)
        btnDelete.click(deleteLoader)

        $('.typeahead_models').typeahead({
            hint: true,
            hightlight: true,
            minLength: 1,
        }, {
            name: 'unit_models',
            source: function(query, syncResults, asyncResults){
                $.get('/api/unit-models/?category=loader&name=' + query, function(response){
                    var matches = response.data.map(model => model.name)
                    console.log("TCL: matches", matches)
                    asyncResults(matches)
                })
            }
        })

        $('.typeahead_brands').typeahead({
            hint: true,
            hightlight: true,
            minLength: 1,
        }, {
            name: 'unit_brands',
            source: function(query, syncResults, asyncResults){
                $.get('/api/unit-brands/?name=' + query, function(response){
                    var matches = response.map(loader => loader.brand)
                    asyncResults(matches)
                })
            }
        })

    })
</script>
@endpush

@endsection
