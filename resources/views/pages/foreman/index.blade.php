{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                
            </div>
            <div class="float-right">
                <a href="{{url()->previous()}}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Foreman</h1>
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Nama Foreman" id="input__foreman">
                    </div>
                    <button id="btn__create_foreman" class="btn btn-primary btn-block" disabled>
                        Tambah
                    </button>
                    <br><br/>
                    <table class="table display compact table-striped table-bordered" id="table__foreman">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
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

<div class="modal fade" id="modal__edit" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Foreman</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Nama</label>
                    <input type="text" name="name" id="input__edit_foreman" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__update_foreman">Simpan</button>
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
                Anda yakin akan menghapus supervisor ini ?
                <input type="hidden" name="id" id="input__delete_foreman">
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" id="btn__delete_foreman">Hapus</button>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('/js/persons.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        var foreman = new Person('foreman')
    
        foreman.registerElements({
            modals: {
                edit: '#modal__edit',
                delete: '#modal__delete'
            },
            buttons: {
                create: '#btn__create_foreman',
                update: '#btn__update_foreman',
                delete: '#btn__delete_foreman'
            },
            inputs: {
                create: '#input__foreman',
                edit: '#input__edit_foreman',
                delete: '#input__delete_foreman'
            }
        })
    
        function renderNameForeman(value, a, data){
            var btnAction = `<div class="float-right">
                                    <button class="btn__show_edit btn btn-primary btn-sm" data-content='${JSON.stringify(data)}'  data-toggle="modal" data-target="#modal__edit"><i class="fa fa-edit"></i></button>
                                    <button class="btn__show_delete btn btn-danger btn-sm"  data-content='${JSON.stringify(data)}' data-toggle="modal" data-target="#modal__delete"><i class="fa fa-trash"></i></button>
                                </div>`;
            return value + btnAction
        }

        foreman.datatableColumns = [
            { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
            { data: 'name' , name: 'name', render: renderNameForeman},
        ]

        foreman.initialize()
    })


</script>
@endpush

@endsection
