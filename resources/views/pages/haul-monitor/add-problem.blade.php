{{-- {{dd(gethostname())}} --}}

@extends('layouts.app')
@section('title', 'Tambah Problem')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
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
                    <div class="form-group row">
                        <input type="hidden" name="setup_unit_id" value="{{$setupunit->id}}" class="form-control">
                        <input type="hidden" name="houler_id" value="{{$setupunit->houler_id}}" class="form-control">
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
                    <br>
                    <br>
                    <h4>Pindah Houler?</h4>
                    <select name="move_houler" id="" class="form-control">
                        <option value="">Pilih Houler</option>
                        @foreach($units as $unit)
                        <option value="{{$unit->id}}">{{$unit->id}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" id="btn__save-problem">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->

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
        function getAttribute(){
            return {
                setup_unit_id: $('input[name=setup_unit_id]').val(),
                houler_id: $('input[name=houler_id]').val(),
                problem_id: $('select[name=problem_id]').val(),
                hour_awal: $('input[name=hour_awal]').val(),
                hour_akhir: $('input[name=hour_akhir]').val(),
                note: $('textarea[name=note]').val(),
                move_houler: $('select[name=move_houler]').val()
            }
        }

        var btnProblem = $('#btn__save-problem')
        btnProblem.click(function(e){
            e.preventDefault()
            btnProblem.find('i').removeClass('fa-save').addClass('fa-spin fa-spinner').parent().prop('disabled', true);

            $.ajax({
                url: window.location.pathname,
                method: 'POST',
                data: getAttribute(),
                success: function(response){
                    console.log("TCL: response", response)
                    swal('Berhasil', response.message, 'success')
                    btnProblem.find('i').addClass('fa-save').removeClass('fa-spin fa-spinner').parent().prop('disabled', false);
                    setTimeout(function(){
                        window.close()
                    }, 1000)
                },
                error: function(response){
                console.log("TCL: response", response.responseJSON.message)
                    swal('Gagal', response.responseJSON.message.problem_id, 'error')
                    btnProblem.find('i').addClass('fa-save').removeClass('fa-spin fa-spinner').parent().prop('disabled', false);
                }
            })
        })
    })
</script>
@endpush

@endsection