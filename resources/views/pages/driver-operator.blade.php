{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Master Driver/Operator')
@section('content')
<div class="container" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <button data-toggle="modal" data-target="#modal__import" class="btn btn-secondary">
                    <i class="fa fa-upload"></i> Import Pekerja
                </button>
                <a href="{{url()->previous()}}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Driver / Operator</h1>
            @include('components.alert')
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Masukkan Nama" id="create_name_driver-operator">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Masukkan ID Pekerja" id="create_employee_id_driver-operator">
                    </div>
                    <div class="form-group">
                        <label for="">Posisi</label>
                        <select name="" id="create_position_driver-operator" class="form-control">
                            <option value="driver">driver</option>
                            <option value="operator">operator</option>
                        </select>
                    </div>
                    <button id="btn__create_driver-operator" class="btn btn-primary btn-block" disabled>
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                    <br><br/>
                    <table class="table display compact table-striped table-bordered" id="table__driver-operator">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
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

<div class="modal fade" id="modal__import" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Pekerja</h5>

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
                    <a href="{{asset('format_import_employee.xlsx')}}" class="btn btn-secondary"><i class="fa fa-download"></i> Download Format</a>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__edit" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Nama</label>
                    <input type="text" name="name" id="edit_name_driver-operator" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">ID</label>
                    <input type="text" name="employee_id" id="edit_employee_id_driver-operator" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="btn__update_driver-operator"><i class="fa fa-save"></i> Simpan</button>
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
                Anda yakin akan menghapus driver/operator ini ?
                <input type="hidden" name="id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button class="btn btn-danger" id="btn__delete_driver-operator"><i class="fa fa-trash"></i> Hapus</button>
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
        var driverOperator = new Person('driver-operator')
    
        driverOperator.attributes = ['name', 'employee_id', 'position']
    
        function renderPosition(value, a, data){
            var btnAction = `<div class="float-right">
                                    <button class="btn__show_edit btn btn-primary btn-sm" data-content='${JSON.stringify(data)}'  data-toggle="modal" data-target="#modal__edit"><i class="fa fa-edit"></i> Edit</button>
                                    <button class="btn__show_delete btn btn-danger btn-sm"  data-content='${JSON.stringify(data)}' data-toggle="modal" data-target="#modal__delete"><i class="fa fa-trash"></i> Hapus</button>
                                </div>`;
            return value + btnAction
        }

        driverOperator.datatableColumns = [
            { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
            { data: 'employee_id' , name: 'employee_id'},
            { data: 'name' , name: 'name'},
            { data: 'position' , name: 'position', render: renderPosition},
        ]

        driverOperator.initialize()
    })


</script>
@endpush

@endsection
