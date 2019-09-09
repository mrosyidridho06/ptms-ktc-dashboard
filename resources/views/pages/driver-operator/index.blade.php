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
            <h1 class="title">Driver / Operator</h1>
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Masukkan Nama" id="input__foreman">
                    </div>
                    <div class="form-group">
                        <label for="">Posisi</label>
                        <select name="" id="input__position" class="form-control">
                            <option value="driver">driver</option>
                            <option value="operator">operator</option>
                        </select>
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

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        function renderPosition(value, a, data){
            var btnAction = `<div class="float-right">
                                    <button class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                </div>`;
            return value + btnAction
        }
        window.foreman = $('#table__foreman').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: window.location.href,
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'name' , name: 'name'},
                { data: 'position' , name: 'position', render: renderPosition},
            ]
        })
        
        var btn = $('#btn__create_foreman')
        var input = $('#input__foreman')

        input.keyup(function(){
            var condition = $(this).val() == '' || $(this).val().length <  4
            btn.prop('disabled', condition)
        });

        btn.click(function(){
            $.ajax({
                url: window.location.href,
                method: 'POST',
                data: {
                    name: $(input).val(),
                    position: $('#input__position').val()
                },
                success: function(a,b,c){
                    window.foreman.ajax.reload()
                    $(input).val('');
                }
            })
        })
    })
</script>
@endpush

@endsection
