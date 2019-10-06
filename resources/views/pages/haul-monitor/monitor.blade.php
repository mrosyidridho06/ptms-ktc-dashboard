@extends('layouts.app')
@section('title', 'Haul Monitor')
@section('content')
<div class="container-fluid" id="page__monitor">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('haul-monitor.index')}}" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Haul Monitor</h1>
            <div class="card">
                <div class="card-body">
                    @if($selected_disposal)
                    <dl class="row">
                        <dt class="col-sm-3">Dumping</dt>
                        <dd class="col-sm-9">
                            {{$selected_disposal->name ?? ''}}
                            <input type="hidden" name="disposal_id" id="disposal" value="{{$selected_disposal->id}}" data-content="{{$selected_disposal->toJson()}}">
                            <input type="hidden" name="setup_id" id="selected_setup" value="{{$setup->id}}">
                        </dd>
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9"><span id="status_text" class="text-danger">Berhenti</span></dd>
                        <dt class="col-sm-3">Date</dt>
                        <dd class="col-sm-9">{{$setup->date}}</dd>
                        <dt class="col-sm-3">Shift</dt>
                        <dd class="col-sm-9">{{$setup->shift}}</dd>
                        <dt class="col-sm-3">Total Unit</dt>
                        <dd class="col-sm-9">{{$setup->units()->count()}}</dd>
                    </dl>
                    @if($setup->sync_status == 0)
                    <div class="alert alert-danger">
                        Gagal menyinkronkan setup, <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="{{$setup->sync_message}}"></i> <button class="btn btn-primary" id="sync_setup" data-id="{{$setup->id}}"><i class="fa fa-refresh"></i> Sync Setup</button>
                    </div>
                    @endif

                    @hasrole('ccr')
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modal__check-setup" data-placement="top" title="{{$setup->sync_message}}"><i class="fa fa-gear"></i> Check Setup</button>
                    {{-- <button class="btn btn-primary" data-toggle="modal" data-target="#modal__add-problem"><i class="fa fa-gear"></i> Tambah Problem</button> --}}
                    <button class="btn btn-primary" id="start_scan" disabled><i class="fa fa-play"></i> Mulai Scan</button>
                    <button class="btn btn-danger" id="stop_scan" style="display:none"><i class="fa fa-stop"></i> Berhenti</button>
                    <button class="btn btn-primary" id="sync_button" style="display:none"><i class="fa fa-exchange"></i> SYNC</button>
                    <br>
                    <br>
                    @endhasrole
                    <input type="text" class="form-control" placeholder="Search...">
                    <br>
                    <table class="table display compact table-striped table-bordered" id="haulMonitor">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>SUPERVISOR</th>
                                <th>FOREMAN</th>
                                <th>PIT</th>
                                <th>BLOK</th>
                                <th>DUMPING</th>
                                <th>TIPE EXCA</th>
                                <th>ID EXCA</th>
                                <th>NAMA OPR.</th>
                                <th>TIPE</th>
                                <th>ID HOULER</th>
                                <th>NAMA DRIVER</th>
                                <th>SHIFT</th>
                                <th>JAM</th>
                                <th>DATE IN DISPOSAL</th>
                                <th>JARAK</th>
                                <th>VESSEL</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="17">
                                    <div class="row">
                                        <div class="col-md-4">
                                            Total Ritasi: <input type="text" name="" id="totalRitasi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Total Production: <input type="text" name="" id="totalProduksi" disabled>
                                        </div>
                                        <div class="col-md-4">
                                            Avg. Distance: <input type="text" name="" id="totalDistance" disabled>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    @else
                    @include('components.alert-disposal')                    
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal__check-setup" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1200px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-gear"></i> Check Setup</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-md-6">
                    <div class="d-flex">
                        <select name="" id="select__add_houler" class="form-control" style="flex:1">
                            @foreach($houlers as $houler)
                            <option value="{{$houler->id}}">{{$houler->id}}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-secondary" id="btn__add_houler">
                            Tambah Unit
                        </button>
                    </div>
                </div>
                <div class="col-md-12">
                    <br>
                    <br>
                    <table id="table__list-setups" class="table table-sm" valign="center" style="vertical-align:center; text-align:center">
                        <thead>
                            <tr>
                                <th rowspan="2">No</th>
                                <th rowspan="2">Driver</th>
                                <th rowspan="2">Hauler</th>
                                <th colspan="2">Hourmeter</th>
                                <th colspan="2">Kilometer</th>
                                <th rowspan="2">Loader (Exca)</th>
                                <th rowspan="2">Operator</th>
                                <th rowspan="2">Front Loading</th>
                                <th rowspan="2">#</th>
                            </tr>
                            <tr>
                                <th>Awal</th>
                                <th>Akhir</th>
                                <th>Awal</th>
                                <th>Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <button id="btn__save_setup" class="btn btn-primary" @if($disposals->count() == 0) disabled @endif>
                        Simpan
                    </button>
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
<script src="{{asset('js/haul-monitor.js')}}"></script>
<script src="{{asset('js/setups.js')}}"></script>
{{-- <script src="{{asset('js/setup-monitors.js')}}"></script> --}}

<script>
    $('[data-toggle="tooltip"]').tooltip()
    $('button').tooltip()
    $(document).ready(function(){
        $('#sync_setup').click(function(){
            var setupID = $(this).data('id')
            $.ajax({
                method: 'POST',
                url: window.location.pathname + '/setup',
                data: {sync: true, setup_id: setupID},
                success: function(response){
                    swal('Berhasil', response.message, 'success')
                    setTimeout(() => {
                        window.location.reload()
                    }, 500);
                },
                error: function(response){
                    console.log("TCL: response", response)
                    swal('Gagal', response.responseJSON.message, 'error')
                }
            })
        })
    })
</script>
@endpush

@endsection
