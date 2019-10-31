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

                    @hasrole('ccr|administrator')
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modal__check-setup" data-placement="top" title="{{$setup->sync_message}}"><i class="fa fa-gear"></i> Check Setup</button>
                    {{-- <button class="btn btn-primary" data-toggle="modal" data-target="#modal__add-problem"><i class="fa fa-gear"></i> Tambah Problem</button> --}}
                    <button class="btn btn-primary" id="start_scan" disabled><i class="fa fa-play"></i> Mulai Scan</button>
                    <button class="btn btn-danger" id="stop_scan" style="display:none"><i class="fa fa-stop"></i> Berhenti</button>
                    {{-- <button class="btn btn-primary" id="sync_buttonn" ><i class="fa fa-exchange"></i> SYNC</button> --}}
                    <button class="btn btn-primary" id="sync_button" style="display:none"><i class="fa fa-exchange"></i> SYNC</button>
                    <div class="float-right">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal__edit"><i class="fa fa-pencil"></i> Edit Data</button>
                        <a class="btn btn-primary" href="{{route('report.record-daily.detail', [$setup->date, 'produksi'])}}"><i class=""></i> Lihat Report</a>
                    </div>
                    <br>
                    <br>
                    @endhasrole
                    {{-- <input type="text" class="form-control" placeholder="Search..."> --}}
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
<div class="modal fade" id="modal__edit" role="dialog">
    <div class="modal-dialog modal-lg" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Pilih Houler</label>
                        <select name="" id="option__houler" class="form-control" multiple>
                        </select>
                        <input type="checkbox" name="all_unit" id="option__all_unit"> Semua Unit
                    </div>
                    <div class="col-md-6">
                        <label for="">Vessel</label>
                        <input type="text" class="form-control" id="option__vessel">
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Driver</label>
                    <select name="" id="option__driver" class="form-control">
                        <option value=""></option>
                    </select>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Loader</label>
                        <select name="" id="option__loader" class="form-control">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="">Operator</label>
                        <select name="" id="option__operator" class="form-control">
                            <option value=""></option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Front Loading</label>
                        <select name="" class="form-control" id="option__front_loading">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="">Distance</label>
                        <input type="text" class="form-control" id="option__distance">
                    </div>
                </div>
                <br/>
                <hr/>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="">Dari Jam</label>
                        <input type="text" name="hour_awal" id="option__hour_awal" class="form-control clock" placeholder="">
                    </div>
                    <div class="col-md-6">
                        <label for="">Sampai dengan</label>
                        <input type="text" name="hour_akhir" id="option__hour_akhir" class="form-control clock" placeholder="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <button class="btn btn-secondary" data-dismiss="modal" aria-label="close">
                        Tutup
                    </button>
                    <button class="btn btn-primary" id="btn__edit_data">
                        <i class="fa fa-save"></i> Simpan
                    </button>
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
                        <i class="fa fa-save"></i> Simpan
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
<script src="{{asset('js/setup.js')}}"></script>
{{-- <script src="{{asset('js/setup-monitors.js')}}"></script> --}}

<script>
    $('[data-toggle="tooltip"]').tooltip()
    $('button').tooltip()
    $('select').select2({
        width: '100%'
    })
    $('.clock').inputmask('99:99')

    $(document).ready(function(){
        var inputs = {
            houler: $("#option__houler"),
            vessel: $('#option__vessel'),
            driver: $('#option__driver'),
            loader: $('#option__loader'),
            distance: $('#option__distance'),
            operator: $('#option__operator'),
            frontLoading: $('#option__front_loading'),
            distance: $('#option__distance'),
            hour_awal: $('#option__hour_awal'),
            hour_akhir: $('#option__hour_akhir'),
            all_unit: $("#option__all_unit")
        }
        
        var selectElements = [
            {
                key: 'houler',
                url: '/api/setup-units',
                placeholder: 'Pilih Unit',
                search: 'houler_id',
                params: {
                    setup_id: $('#selected_setup').val()
                },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.houler_id,
                        text: item.houler_id
                    });
                },
                select2: {
                    multiple: true
                }
            },
            {
                key: 'driver',
                url: '/api/persons',
                placeholder: 'Pilih Driver',
                search: 'id',
                params: {
                    position: 'driver'
                },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: item.name
                    });
                }
            },
            {
                key: 'operator',
                placeholder: 'Pilih Operator',
                url: '/api/persons',
                search: 'id',
                params: {
                    position: 'operator'
                },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: item.name
                    });
                }
            },
            {
                key: 'frontLoading',
                placeholder: 'Pilih Front Loading',
                url: '/api/front-loadings',
                search: 'id',
                params: {
                    disposal_id: {{$disposal}}
                },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: 'PIT' + item.pit + ' ' + 'BLOK' + ' ' + item.blok
                    });
                }
            },
            {
                key: 'loader',
                placeholder: 'Pilih Loader',
                url: '/api/unit-loaders',
                search: 'id',
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id_exc,
                        text: item.id_exc
                    });
                }
            }
        ]
        
        selectElements.map(function(config){
            var additional = config.select2 || {}
            var options = Object.assign(additional, {
                minimumInputLength: -1,
                placeholder: config.placeholder,
                ajax: {
                    url: config.url,
                    dataType: "json",
                    type: "GET",
                    data: function (params) {
                        var additionalParameter = config.params || {} 
                        return Object.assign(additionalParameter, {[config.search]: params.term || "", page: params.page || 1})
                    },
                    processResults: function (data) {
                        data.page = data.page || 1;
                        return {
                            results: data.data.map(config.result),
                            pagination: {
                                more: data.next_page_url ? true : false
                            }
                        }
                    },
                    cache: true,
                    delay: 250
                }
            })
            inputs[config.key].select2(options);
        })


        inputs.houler.change(function(){
            console.log("TCL: value", value)
            var value = $(this).val()
            if(_.isEmpty(value)){
                return
            }
            
            var selected = inputs.houler.select2('data')[0]
            inputs.vessel.val(selected.houler.bcm)

            if(value.length == 1){
                var driver = new Option(selected.driver.name, selected.driver_id, false, false)
                inputs.driver.append(driver).val(selected.driver.id).trigger('change').prop('disabled', false)
            }else{
                inputs.driver.prop('disabled', true).val('').trigger('change');
            }

            var loader = new Option(selected.loader_id, selected.loader_id, false, false)
            var operator = new Option(selected.operator.name, selected.operator_id, false, false)
            var frontLoading = new Option(selected.front_loading_detail, selected.front_loading_id, false, false)
            inputs.loader.append(loader).val(selected.loader_id).trigger('change')
            inputs.operator.append(operator).val(selected.operator_id).trigger('change')
            inputs.frontLoading.append(frontLoading).val(selected.front_loading_id).trigger('change')
            inputs.distance.val(selected.front_loading.distance)
        })

        inputs.frontLoading.change(function(){
            if(_.isEmpty($(this).val())){
                return
            }
            var selected = inputs.frontLoading.select2('data')[0]
            inputs.distance.val(selected.distance)
        })

        inputs.all_unit.change(function(){
            var value = $(this).prop('checked')
            inputs.houler.prop('disabled', value).val('').trigger('change')
            inputs.driver.prop('disabled', value).val('').trigger('change')
        })

        var btnEditData = $('#btn__edit_data')

        function resetFormEditDataRecord(){
            Object.keys(inputs).map(function(key){
                if(key == 'all_unit'){
                    $(inputs[key]).prop('checked', false).trigger('change')
                }else{
                    $(inputs[key]).val('').trigger('change')
                }
            })
        }
        
        function getAttributeFromModal(){
            var attr = {}
            Object.keys(inputs).map(function(key){
                var value = $(inputs[key]).val()
                if(key == 'all_unit'){
                    value = $(inputs[key]).prop('checked') ? 1 : 0
                }
                attr[key] = value
            })

            return Object.assign(attr, {setup_id: $('#selected_setup').val()})
        }
        
        function changeDataRecord(){
            var attributes = getAttributeFromModal()
            console.log("TCL: changeDataRecord -> attributes", attributes)
            var message = attributes.hour_awal ? 'data dari jam ' + attributes.hour_awal + ' s/d ' + attributes.hour_akhir : 'semua data'
            if(!window.confirm('Anda akan mengedit ' + message)){
                return null
            }
            btnEditData.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner')
            $.ajax({
                method: 'PATCH',
                url: '/api/haul-monitors', 
                data: attributes,
                success: function(response){
                    btnEditData.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                    swal("Berhasil", response.message, "success");
                    resetFormEditDataRecord()
                    $('#haulMonitor').DataTable().ajax.reload()
                },
                error: function(response){
                    console.log("TCL: changeDataRecord -> response", response.responseJSON)
                    btnEditData.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                    var message = response.responseJSON.message
                    swal("Gagal", message, "error");
                }
            })
        }

        btnEditData.click(changeDataRecord)
    })
</script>
@endpush

@endsection
