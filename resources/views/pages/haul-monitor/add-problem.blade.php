{{-- {{dd(gethostname())}} --}}

@extends('layouts.app')
@section('title', 'Tambah Problem')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="pull-right">
                <a href="{{route('haul-monitor.monitor', $setup->disposal_id)}}" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Productivity Problem</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-3">Tanggal</dt>
                                <dd class="col-sm-9">{{$setup->date}}</dd>
                                <dt class="col-sm-3">Shift</dt>
                                <dd class="col-sm-9">{{$setup->shift}}</dd>
                                <dt class="col-sm-3">Disposal</dt>
                                <dd class="col-sm-9">{{$setup->disposal->name}}</dd>
                                <dt class="col-sm-3">Houler</dt>
                                <dd class="col-sm-9">{{$setupunit->houler_id}}</dd>
                                <dt class="col-sm-3">Supir</dt>
                                <dd class="col-sm-9">{{$setupunit->driver->name}}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-3">Kilometer</dt>
                                <dd class="col-sm-9">{{$setupunit->kilometer_awal}} / {{$setupunit->kilometer_akhir}}</dd>
                                <dt class="col-sm-3">Hourmeter</dt>
                                <dd class="col-sm-9">{{$setupunit->hourmeter_awal}} / {{$setupunit->hourmeter_akhir}}</dd>
                                <dt class="col-sm-3">Loader</dt>
                                <dd class="col-sm-9">{{$setupunit->loader_id}}</dd>
                                <dt class="col-sm-3">Front Loading</dt>
                                <dd class="col-sm-9">PIT {{$setupunit->frontLoading->pit}} BLOK {{$setupunit->frontLoading->blok}}</dd>
                                <dt class="col-sm-3">Jarak</dt>
                                <dd class="col-sm-9">{{$setupunit->frontLoading->distance}}</dd>
                            </dl>
                        </div>
                    </div>
                    <div id="accordion">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#addProblem" aria-expanded="true" aria-controls="addProblem">
                                <i class="fa fa-plus-circle"></i> Tambah
                                </button>
                            </h5>
                            </div>
                        
                            <div id="addProblem" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <form action="" id="form__create">
                                    <div class="form-group">
                                        <label for="">Problem</label>
                                        <select name="problem_id" id="" class="form-control">
                                            @foreach($problems as $problem)
                                            <option value="{{$problem->id}}">
                                                {{$problem->name}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="hidden" name="setup_unit_id" value="{{$setupunit->id}}" class="form-control">
                                    <input type="hidden" name="houler_id" value="{{$setupunit->houler_id}}" class="form-control">
                                    <div class="form-group">
                                        <label for="">Unit</label>
                                        <select name="unit_id" class="form-control" id="">
                                            <optgroup label="Houler">
                                                <option data-type="houler" selected>{{$setupunit->houler_id}}</option>
                                            </optgroup>
                                            <optgroup label="Exca">
                                                @foreach($loaders as $loader)
                                                <option data-type="loader">{{$loader}}</option>
                                                @endforeach
                                            </optgroup>
                                           {{-- <optgroup label="All">
                                                <option value="all">Semua Unit</option>
                                            </optgroup> --}}
                                        </select>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="">IN</label>
                                            <input type="text" name="hour_awal" class="form-control time">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">OUT</label>
                                            <input type="text"  name="hour_akhir" class="form-control time">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="">Hourmeter</label>
                                            <input type="text" name="hourmeter" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Kilometer</label>
                                            <input type="text"  name="kilometer" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Lokasi</label>
                                        <input type="text" name="location" id="" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Catatan</label>
                                        <textarea class="form-control" name="note" id="" ></textarea>
                                    </div>
                                    <br>
                                    <br>
                                    <h4>Pindah Unit?</h4>
                                    <select name="move_unit_id" id="" class="form-control">
                                        <option value=""></option>
                                    </select>
                                    <br>
                                    <br>
                                </form>
                                <button class="btn btn-primary" id="btn__add-problem">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#listProblem" aria-expanded="true" aria-controls="listProblem">
                                <i class="fa fa-list"></i> List Problem
                                </button>
                            </h5>
                            </div>
                        
                            <div id="listProblem" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="list__problem" class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Problem</th>
                                                <th>In</th>
                                                <th>Out</th>
                                                <th>Hourmeter</th>
                                                <th>Kilometer</th>
                                                <th>Lokasi</th>
                                                <th>Ket</th>
                                                <th>#</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($setupunit->houler->problems($setup->id)->get() as $index => $problem)
                                            <tr>
                                                <td>{{++$index}}</td>
                                                <td>{{$problem->problem->name}}</td>
                                                <td>{{$problem->hour_awal}}</td>
                                                <td>{{$problem->hour_akhir}}</td>
                                                <td>{{$problem->hourmeter}}</td>
                                                <td>{{$problem->kilometer}}</td>
                                                <td>{{$problem->location}}</td>
                                                <td>{{$problem->note}}</td>
                                                <td>
                                                    <button class="btn__edit btn btn-sm btn-primary" data-toggle="modal" data-target="#modal__edit" data-content="{{$problem->toJson()}}"><i class="fa fa-pencil"></i> Edit</button>
                                                    <button class="btn__delete btn btn-sm btn-danger" data-toggle="modal" data-target="#modal__delete" data-content="{{$problem->toJson()}}"><i class="fa fa-trash"></i> Hapus</button>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="9" class="text-center">Tidak ada data</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->

<!-- Modal -->
<div class="modal fade" id="modal__edit" tabindex="-1" role="dialog" aria-labelledby="modal__editLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modal__editLabel">Edit </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" id="form__edit">
                <div class="form-group">
                    <label for="">Problem</label>
                    <select name="problem_id" id="" class="form-control">
                        @foreach($problems as $problem)
                        <option value="{{$problem->id}}">
                            {{$problem->name}}
                        </option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="setup_unit_id" value="{{$setupunit->id}}" class="form-control">
                <input type="hidden" name="houler_id" value="{{$setupunit->houler_id}}" class="form-control">
                <input type="hidden" name="productivity_problem_id">
                <div class="form-group">
                    <label for="">Unit</label>
                    <select name="unit_id" class="form-control" id="">
                        <optgroup label="Houler">
                            <option data-type="houler" selected>{{$setupunit->houler_id}}</option>
                        </optgroup>
                        <optgroup label="Exca">
                            @foreach($loaders as $loader)
                            <option data-type="loader">{{$loader}}</option>
                            @endforeach
                        </optgroup>
                       {{-- <optgroup label="All">
                            <option value="all">Semua Unit</option>
                        </optgroup> --}}
                    </select>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">IN</label>
                        <input type="text" name="hour_awal" class="form-control time">
                    </div>
                    <div class="col-md-6">
                        <label for="">OUT</label>
                        <input type="text"  name="hour_akhir" class="form-control time">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Hourmeter</label>
                        <input type="text" name="hourmeter" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="">Kilometer</label>
                        <input type="text"  name="kilometer" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Lokasi</label>
                    <input type="text" name="location" id="" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Catatan</label>
                    <textarea class="form-control" name="note" id="" ></textarea>
                </div>
                <br>
                <br>
                <h4>Pindah Unit?</h4>
                <select name="move_unit_id" id="" class="form-control">
                    <option value="">Pilih Houler</option>
                    @foreach($units as $unit)
                    <option value="{{$unit->id}}">{{$unit->id}}</option>
                    @endforeach
                </select>
                <br>
                <br>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="btn__save">Save changes</button>
        </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modal__delete" tabindex="-1" role="dialog" aria-labelledby="modal__editLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modal__editLabel">Hapus </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id">
            Anda yakin akan menghapus ini
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-danger" id="btn__delete">Hapus</button>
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
        var modalDelete = $('#modal__delete')
        var btnSaveProblem = $('#btn__save')
        var btnDeleteProblem = $('#btn__delete')        

        $('select').select2({
            width: '100%',
        })

        $('.time').inputmask('99:99')
        
        function getAttribute(parentEl){
            if(typeof parentEl == 'undefined'){
                parentEl = $
            }
            var unit = parentEl.find('select[name=unit_id]')  ;
            console.log("TCL: getAttribute -> parent", parent)
            console.log("TCL: getAttribute -> unit", unit)
            
            return {
                setup_unit_id: parentEl.find('input[name=setup_unit_id]').val(),
                unit_id: unit.val(),
                unit_category: unit.find(':selected').data('type'),
                problem_id: parentEl.find('select[name=problem_id]').val(),
                hour_awal: parentEl.find('input[name=hour_awal]').val(),
                hour_akhir: parentEl.find('input[name=hour_akhir]').val(),
                note: parentEl.find('textarea[name=note]').val(),
                hourmeter: parentEl.find('input[name=hourmeter]').val(),
                kilometer: parentEl.find('input[name=kilometer]').val(),
                location: parentEl.find('input[name=location]').val(),
                move_unit_id: parentEl.find('select[name=move_unit_id]').val()
            }
        }

        var btnAddProblem = $('#btn__add-problem')
        btnAddProblem.click(function(e){
            e.preventDefault()
            btnAddProblem.find('i').removeClass('fa-save').addClass('fa-spin fa-spinner').parent().prop('disabled', true);

            $.ajax({
                url: window.location.pathname,
                method: 'POST',
                data: getAttribute($('#form__create')),
                success: function(response){
                    console.log("TCL: response", response)
                    swal('Berhasil', response.message, 'success')
                    btnAddProblem.find('i').addClass('fa-save').removeClass('fa-spin fa-spinner').parent().prop('disabled', false);
                    setTimeout(function(){
                        window.location.reload()
                    }, 500)
                },
                error: function(response){
                    console.log("TCL: response", response.responseJSON.message)
                    btnAddProblem.find('i').addClass('fa-save').removeClass('fa-spin fa-spinner').parent().prop('disabled', false);
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        })

        $('.btn__edit').click(function(){
            var data = $(this).data('content')
            console.log("TCL: data", data)
            modalEdit.find('input[name=productivity_problem_id]').val(data.id)
            modalEdit.find('select[name=unit_houler]').val(data.is_all_unit ? 'all' : data.unit_id).trigger('change')
            modalEdit.find('select[name=problem_id]').val(data.problem_id).trigger('change')
            modalEdit.find('input[name=hour_awal]').val(data.hour_awal)
            modalEdit.find('input[name=hour_akhir]').val(data.hour_akhir)
            modalEdit.find('textarea[name=note]').val(data.note)
            modalEdit.find('input[name=hourmeter]').val(data.hourmeter)
            modalEdit.find('input[name=kilometer]').val(data.kilometer)
            modalEdit.find('input[name=location]').val(data.location)
        })

        $('.btn__delete').click(function(){
            var data = $(this).data('content')
            console.log("TCL: data", data)
            modalDelete.find('input[name=id]').val(data.id)
        })

        btnSaveProblem.click(function(){
            btnSaveProblem.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner');
            var attributes = getAttribute(modalEdit)
            $.ajax({
                method: 'PATCH',
                url: window.location.pathname + '/' + modalEdit.find('input[name=productivity_problem_id]').val(),
                data: attributes,
                success: function(response){
                    btnSaveProblem.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner');
                    swal('Berhasil', response.message, 'success')                    
                    modalEdit.modal('hide')
                    setTimeout(function(){
                        window.location.reload()
                    }, 500)
                },
                error: function(response){
                    console.log("TCL: response", response.responseJSON.message)
                    btnSaveProblem.find('i').addClass('fa-save').removeClass('fa-spin fa-spinner').parent().prop('disabled', false);
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        })

        $('select[name=unit_id]').change(function(){
            $(this).closest('form').find('select[name=move_unit_id]').val('').prop('disabled', $(this).val() == 'all').trigger('change')
        })

        $('select[name=move_unit_id]').select2({
            minimumInputLength: -1,
            placeholder: 'Pilih Unit',
            allowClear: true,
            ajax: {
                url: function(){
                    var el = $(this).closest('form').find('select[name=unit_id]');
                    var unit_id = el.val()
                    var unit_category = el.find(':selected').data('type')
                    return '/api/unit-' + unit_category + 's?tags=true&except=' + unit_id
                },
                processResults: function (data) {
                    data.page = data.page || 1;
                    return {
                        results: data.data.map(function(item){
                            return {id: item.id || item.id_exc, text: item.id || item.id_exc}
                        }),
                        pagination: {
                            more: data.next_page_url ? true : false
                        }
                    }
                },
                // cache: true,
                delay: 250
            },
            
        })
        
        
        btnDeleteProblem.click(function(){
            btnDeleteProblem.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner');
            var productivityProblemID = modalDelete.find('input[name=id]').val()
            console.log("TCL: productivityProblemID", productivityProblemID)
            $.ajax({
                method: 'DELETE',
                url: window.location.pathname + '/' + productivityProblemID,
                success: function(response){
                    btnDeleteProblem.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner');
                    swal('Berhasil', response.message, 'success')                    
                    modalDelete.modal('hide')
                    setTimeout(function(){
                        window.location.reload()
                    }, 500)
                },
                error: function(response){
                    console.log("TCL: response", response.responseJSON.message)
                    btnDeleteProblem.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner');
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        })
    })
</script>
@endpush

@endsection
