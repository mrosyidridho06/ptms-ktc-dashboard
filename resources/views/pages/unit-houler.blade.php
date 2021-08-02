@extends('layouts.app')
@section('title', 'Master Unit Houler')
@section('content')
<div class="container" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <button data-toggle="modal" data-target="#modal__create" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Tambah Unit
                </button>
                <button data-toggle="modal" data-target="#modal__import" class="btn btn-secondary">
                    <i class="fa fa-upload"></i> Import Unit
                </button>
            </div>
            <h1 class="title">Unit Houler</h1>
            @include('components.alert')
            <div class="card">
                <div class="card-body">
                    <table class="table display compact table-striped table-bordered" id="table__unit-houlers">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Model</th>
                                <th>BCM</th>
                                <th>Kilometer</th>
                                <th>Hourmeter</th>
                                <th>Tags</th>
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
                <h5 class="modal-title">Tambah Unit</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">ID</label>
                    <input type="number" name="id" id="" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Model</label>
                    <input type="text" name="model" id="" class="form-control typeahead_models">
                </div>
                <div class="form-group">
                    <label for="">BCM</label>
                    <input type="number" name="bcm" id="" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button id="btn__create_houler" class="btn btn-primary">Tambah</button>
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
                    {{-- <button class="btn btn-default" data-dismiss="modal">Tutup</button> --}}
                    <a href="{{asset('format_import_unit_houler.xlsx')}}" class="btn btn-secondary"><i class="fa fa-download"></i> Download Format</a>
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
                <h5 class="modal-title">Edit Unit</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">ID</label>
                    <input type="number" name="id" id="" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Model</label>
                    <input type="text" name="model" id="" class="form-control typeahead_models">
                </div>
                <div class="form-group">
                    <label for="">BCM</label>
                    <input type="number" name="bcm" id="" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button id="btn__edit_houler" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__delete" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Unit <span id="detail_name"></span></h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="" class="form-control">
                Anda yakin akan menghapus ini ?
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button id="btn__delete_houler" class="btn btn-danger">Hapus</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal__tags" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tags <span id="detail_name"></span></h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="" class="form-control">
                <h3>Input Tag</h3>
                <input type="text" placeholder="Masukkan ID Tag" name="tags[]" id="" class="form-control" disabled>
                <input type="text" placeholder="Masukkan ID Tag" name="tags[]" id="" class="form-control" disabled>
                <input type="text" placeholder="Masukkan ID Tag" name="tags[]" id="" class="form-control" disabled>
                <br>
                <h3>Pindahkan Tag ?</h3>
                <div class="form-group">
                    <label for="">Unit Tujuan</label>
                    <select id="moveTags" name="" id="" class="form-control" disabled>
                        <option value=""></option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button id="btn__tags_houler" class="btn btn-primary">Simpan</button>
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
        var btnCreate = $('#btn__create_houler')
        var modalCreate = $('#modal__create')

        var btnEdit = $('#btn__edit_houler')
        var modalEdit = $('#modal__edit')

        var btnDelete = $('#btn__delete_houler')
        var modalDelete =$('#modal__delete')

        var btnTags = $('#btn__tags_houler')
        var modalTags = $('#modal__tags')

        var renderAction = function(value, a, data){
            return `
                <button data-toggle="modal" data-target="#modal__edit" data-content='${JSON.stringify(data)}' class="btn__edit btn btn-sm btn-primary"><i class="fa fa-pencil"></i> Edit Unit</button>
                <button data-toggle="modal" data-target="#modal__tags" data-content='${JSON.stringify(data)}' class="btn__tags btn btn-sm btn-primary"><i class="fa fa-pencil"></i> Edit Tag</button>
                <button data-toggle="modal" data-target="#modal__delete" data-content='${JSON.stringify(data)}' class="btn__delete btn btn-sm btn-danger"><i class="fa fa-trash"></i> Hapus</button>
            `
        }
        
        window.dtTable = $('#table__unit-houlers').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: window.location.pathname,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'id', name: 'id' },
                { data: 'model.name', name: 'model.name' },
                { data: 'bcm', name: 'bcm' },
                { data: 'kilometer', name: 'kilometer' },
                { data: 'hourmeter', name: 'hourmeter' },
                { data: 'is_have_tags', name: 'is_have_tags', render: (value) => `<i class="fa ${value ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'}"></i>`, searchable: false },
                { data: 'action', render: renderAction, orderable: false, searchable: false}
            ]
        })

        window.dtTable.on('draw.dt', function(){
            $('.btn__edit').click(function(){
                var data = $(this).data('content')
                modalEdit.find('input[name=id]').val(data.id).prop('disabled', data.is_have_tags)
                modalEdit.find('input[name=model]').val(data.model.name)
                modalEdit.find('input[name=bcm]').val(data.bcm)
            })

            $('.btn__delete').click(function(){
                var data = $(this).data('content')
                $('#detail_name').html(data.id)
                modalDelete.find('input[name=id]').val(data.id)
            })

            $('.btn__tags').click(function(){
                var data = $(this).data('content')
                modalTags.find('input[name=id]').val(data.id)
                $.get(window.location.pathname + '/' + data.id + '/tags', function(response){
                    modalTags.find('input[name="tags[]"]').prop('disabled', false)
                    var check = response.length == 0;
                    $('#moveTags').prop('disabled', check)

                    if(!check){
                        $('#moveTags').select2( {
                            minimumInputLength: -1,
                            placeholder: 'Pilih Unit',
                            allowClear: true,
                            ajax: {
                                url: '/api/unit-houlers',
                                dataType: "json",
                                type: "GET",
                                data: function (params) {
                                    return {id: params.term || "", page: params.page || 1, tags: false, except: data.id}
                                },
                                processResults: function (data) {
                                    data.page = data.page || 1;
                                    return {
                                        results: data.data.map(function(item){
                                            return {id: item.id, text: item.id}
                                        }),
                                        pagination: {
                                            more: data.next_page_url ? true : false
                                        }
                                    }
                                },
                                cache: true,
                                delay: 250
                            }
                        })
                        // $.get('/api/unit-houlers?tags=false&except=' + data.id, function(data){
                        //     var options = "<option value=''>Pilih</option>"
                        //     data.map(function(data){
                        //         options += `<option value="${data.id}">${data.id}</option>`
                        //     })
                        //     $('#moveTags').html(options)
                        // })

                    }
                    
                    modalTags.find('input[name="tags[]"]').map(function(index, element){
                        var houler = response[index]
                        var tag = houler == undefined ? null : houler.tag
                        $(element).val(tag)
                    })
                })

            })
        })
        
        function createHouler(){
            var attributes = {
                id: modalCreate.find('input[name=id]').val(),
                model: modalCreate.find('input[name=model]').val(),
                bcm: modalCreate.find('input[name=bcm]').val(),
            }

            var isEmpty = false;
            Object.keys(attributes).map(function(key){
                if(attributes[key] == ''){
                    isEmpty = true
                }
            })

            if(isEmpty){
                return swal('Gagal', 'Silahkan isi form inputan', 'error')
            }

            $.ajax({
                url: window.location.pathname,
                data: attributes,
                method: 'POST',
                success: function(response){
                    modalCreate.modal('hide')
                    window.dtTable.ajax.reload()
                    swal('Berhasil', response.message, 'success')


                    modalCreate.find('input[name=id]').val('')
                    modalCreate.find('input[name=model]').val('')
                    modalCreate.find('input[name=bcm]').val('')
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


        function updateHouler(){
            var attributes = {
                id: modalEdit.find('input[name=id]').val(),
                model: modalEdit.find('input[name=model]').val(),
                bcm: modalEdit.find('input[name=bcm]').val(),
            }

            var isEmpty = false;
            Object.keys(attributes).map(function(key){
                if(attributes[key] == ''){
                    isEmpty = true
                }
            })

            if(isEmpty){
                return swal('Gagal', 'Silahkan isi form inputan', 'error')
            }

            $.ajax({
                url: window.location.pathname + '/' + attributes.id,
                data: attributes,
                method: 'PATCH',
                success: function(response){
                    modalEdit.modal('hide')
                    window.dtTable.ajax.reload()
                    swal('Berhasil', response.message, 'success')
                }
            })
        }

        function deleteHouler(){
            $.ajax({
                url: window.location.pathname + '/' + modalDelete.find('input[name=id]').val(),
                method: 'DELETE',
                success: function(response) {
                    modalDelete.modal('hide')
                    window.dtTable.ajax.reload()
                    swal('Berhasil', response.message, 'success')
                },
                error: function(error){
                    if(error.status == 500){
                        swal('Gagal', 'Anda tidak dapat menghapus data yang menjadi rujukan data lain.', 'error')
                        modalDelete.modal('hide')
                    }
                    
                }
            })
        }

        function saveTags(){
            var houlerID = modalTags.find('input[name=id]').val()
            var tags = modalTags.find('input[name="tags[]"]').map(function(index, element){
                return $(element).val()
            }).toArray()

            $.ajax({
                url: window.location.pathname + '/' + houlerID + '/tags',
                method: 'POST',
                data: {tags: tags, target_move_id: $('#moveTags').val()},
                success: function(response){
                    modalTags.modal('hide')
                    window.dtTable.ajax.reload()
                    swal('Berhasil', response.message, 'success')
                    modalTags.find('input').val('')
                },
                error: function(response){
                    console.error(response)
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        }
        
        btnCreate.click(createHouler)
        btnEdit.click(updateHouler)
        btnDelete.click(deleteHouler)
        btnTags.click(saveTags)

        $('.typeahead_models').typeahead({
            hint: true,
            hightlight: true,
            minLength: 1,
        }, {
            name: 'unit_models',
            source: function(query, syncResults, asyncResults){
                $.get('/api/unit-models/?category=houler&name=' + query, function(response){
                    var matches = response.data.map(model => model.name)
                    console.log("TCL: matches", matches)
                    asyncResults(matches)
                })
            }
        })
    })
</script>
@endpush

@endsection
