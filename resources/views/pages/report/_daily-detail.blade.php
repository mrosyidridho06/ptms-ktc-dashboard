{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Daily')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="pull-right">
                @if($type_of_detail == 'produksi')
                <a href="{{route('report.record-daily')}}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
                <div class="btn-group" role="group" aria-label="First group">
                    <button type="button" class="btn btn-secondary">Produksi</button>
                    <a class="btn btn-primary" href="{{route('report.record-daily.detail', [$date, 'ritasi'])}}">Ritasi</a>
                </div>
                @else
                <a href="{{route('report.record-daily')}}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
                <div class="btn-group" role="group" aria-label="First group">
                    <a class="btn btn-primary" href="{{route('report.record-daily.detail', [$date, 'produksi'])}}">Produksi</a>
                    <button type="button" class="btn btn-secondary">Ritasi</button>
                </div>
                @endif
            </div>
            <h1 class="title">Record Daily {{$date}}</h1>
            @if(count($setups) == 0)
            <div class="alert alert-danger">
                Tidak ada data untuk {{$disposal->name}} pada tanggal {{$date}}, Silahkan pilih disposal yang lain
            </div>
            @endif
            <div class="row">
                <div class="col-md-4">
                    <select name="disposal" id="filterDisposal" class="form-control">
                        @foreach(\App\Models\Disposal::all() as $disposal)
                        <option value="{{$disposal->id}}" {{$disposal->id == request()->query('disposal', 1) ? 'selected' : ''}}>{{$disposal->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @foreach($shifts as $shift)
            @php
            $setup = $setups->where('shift', strtolower($shift->name))->first();
            $start = \Carbon\Carbon::parse($shift->start);
            $end = \Carbon\Carbon::parse($shift->end);
            if($start->gte($end)){
                $end = $end->addDays();
            }
            $diff = $start->diffInHours($end);
            $collect_data_loader = collect();
            $list_clocks = [];
            $list_data = []; //data produksi / ritase tergantung type_of_detail
            @endphp
            <div class="card">
                <div class="card-header">
                    Shift {{$shift->name}}
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Total Unit</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->units()->count() : 0}}</dd>
                        <dt class="col-sm-3">Total {{ucwords($type_of_detail)}}</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->{'total_'.$type_of_detail} : 0}}</dd>
                    </dl>
                    <br>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="report-tab_{{$shift->name}}" data-toggle="tab" href="#report_{{$shift->name}}" role="tab" aria-controls="report_{{$shift->name}}" aria-selected="false">Report</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="grafik-tab_{{$shift->name}}" data-toggle="tab" href="#grafik_{{$shift->name}}" role="tab" aria-controls="grafik_{{$shift->name}}" aria-selected="true">Grafik</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="report_{{$shift->name}}" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="table-responsive">
                                <table class="table display compact table-bordered table-sm">
                                    <thead class="thead-dark" style="text-align:center;">
                                        <tr>
                                            <th style="vertical-align:middle" rowspan="2">#</th>
                                            <th style="vertical-align:middle" rowspan="2">ID EXCA</th>
                                            <th style="vertical-align:middle" rowspan="2">JARAK</th>
                                            <th style="vertical-align:middle" rowspan="2">PIT</th>
                                            <th style="vertical-align:middle" rowspan="2">BLOCK</th>
                                            <th style="vertical-align:middle" rowspan="2">HAULER</th>
                                            <th style="vertical-align:middle" colspan="{{$diff+2}}">JAM</th>
                                        </tr>
                                        <tr>
                                            @for($i=0; $i<$diff; $i++)
                                            @php
                                            $hour_awal = $i == 0 ? $start : $start->addHours();
                                            $hour_akhir = \Carbon\Carbon::parse($hour_awal)->addHours();
                                            array_push($list_clocks, $hour_awal->format('H:i'));
                                            @endphp
                                            <th>{{$hour_awal->format('H') . ' - ' . $hour_akhir->format('H')}}</th>
                                            @endfor
                                            <th>TOTAL</th>
                                            <th>AVG</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($setup ? $setup->units->groupBy('loader_id') : [] as $loader => $setup_units)
                                        @php
                                        $first_unit = $setup_units->first();
                                        $start = \Carbon\Carbon::parse($shift->start);
                                        $end = \Carbon\Carbon::parse($shift->end);
                                        if($start->gte($end)){
                                            $end = $end->addDays();
                                        }
                                        $collect_data = collect();

                                        $units = App\Models\Views\HaulMonitorView::getUnitByLoader($setup->id, $loader);
                                        @endphp
                                        <tr style="background: #d9d3d3dd">
                                            <td>+</td>
                                            <td>{{$loader}}</td>
                                            <td>{{$first_unit->frontLoading->distance}}</td>
                                            <td>{{$first_unit->frontLoading->pit}}</td>
                                            <td>{{$first_unit->frontLoading->blok}}</td>
                                            <td>{{$units->count()}} Unit</td>
                                            @for($i=0; $i<$diff; $i++)
                                            @php
                                            $hour_awal = $i == 0 ? $start : $start->addHours();
                                            $hour_akhir = \Carbon\Carbon::parse($hour_awal)->addHours();

                                            $totalPerHour = $units->sum(function($unit) use($setup_units, $hour_awal, $type_of_detail) { 
                                                $getUnit = $setup_units->where('houler_id', $unit->id)->first();
                                                if(!$getUnit){
                                                    return 0;
                                                }
                                                return $getUnit->{'getTotal'.ucwords($type_of_detail)}($hour_awal) ; 
                                            });
                                            
                                            $collect_data->push($totalPerHour);
                                            $hasproblem = App\Models\SetupUnit::where('loader_id', $loader)->where('setup_id', $setup->id)->first()->isHasProblem($setup->id, $hour_awal, 'loader');
                                            // if($loader = 1341){
                                            //     dd($hasproblem);
                                            //     dd($setup->id);
                                            // }
                                            @endphp
                                            <td @if($hasproblem) data-setup="{{$setup->id}}" data-type="loader" data-unit="{{$loader}}" data-hour="{{$hour_awal}}" data-toggle="modal" data-target="#modal__detail-problem" data-placement="right" title="Klik untuk detail" class="has-problem" @endif>{{$totalPerHour}}</td>
                                            @endfor
                                            @php
                                            $total_production_loader = $units->sum('total_'.$type_of_detail);
                                            $collect_data_loader->push($total_production_loader);
                                            @endphp
                                            <td>{{$total_production_loader}}</td>
                                            <td>{{round($collect_data->avg())}}</td>
                                        </tr>
                                        
                                        @foreach($units as $unit)
                                        @php
                                        $start = \Carbon\Carbon::parse($shift->start);
                                        $end = \Carbon\Carbon::parse($shift->end);
                                        if($start->gte($end)){
                                            $end = $end->addDays();
                                        }
                                        @endphp
                                        <tr>
                                            <td colspan="5"></td>
                                            <td>{{$unit->id}}</td>
                                            @for($i=0; $i<$diff; $i++)
                                            @php
                                            $hour_awal = $i == 0 ? $start : $start->addHours();
                                            $hour_akhir = \Carbon\Carbon::parse($hour_awal)->addHours();
                                            $detail = $unit->details->where('time', $hour_awal->format('H'))->first();
                                            $data_total = $detail->{'total_'.$type_of_detail} ?? 0;
                                            try {
                                                $hasproblem = App\Models\SetupUnit::where('houler_id', $unit->id)->where('setup_id', $setup->id)->first()->isHasProblem($setup->id, $hour_awal);
                                                //code...
                                            } catch (\Throwable $th) {
                                                //dd($setup->id);
                                                //dd(App\Models\SetupUnit::where('houler_id', $unit->id)->where('setup_id', $setup->id)->first());
                                                throw $th;
                                            }
                                            array_push($list_data, $data_total);
                                            @endphp
                                            <td @if($hasproblem) data-setup="{{$setup->id}}" data-type="houler" data-unit="{{$unit->id}}" data-hour="{{$hour_awal}}" data-toggle="modal" data-target="#modal__detail-problem" data-placement="right" title="Klik untuk detail" class="has-problem" @endif>{{$data_total}}</td>
                                            @endfor
                                            <td>{{($unit->{'total_'.$type_of_detail})}}</td>
                                            <td></td>
                                        </tr>
                                        @endforeach
                                        @empty
                                        <tr>
                                            <td class="text-center" colspan="{{7 + ($diff+1)}}">Tidak ada data</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="16" class="text-right">Total :</td>
                                            <td>{{$collect_data_loader->sum()}}</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="grafik_{{$shift->name}}" role="tabpanel" aria-labelledby="grafik-tab">
                            <br>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Pilih Unit</label>
                                        <select name="" id="" class="form-control select__unit" data-shift="{{$shift->name}}" multiple>
                                            @foreach($setup->units ?? [] as $unit)
                                            <option>{{$unit->houler_id}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Pilih Exca</label>
                                        <select name="" id="" class="form-control select__loader" data-shift="{{$shift->name}}">
                                            <option value=""></option>
                                            @php
                                            $excas = $setup->units ?? [];
                                            if(!empty($excas)){
                                                $excas = $excas->groupBy('loader_id');
                                            }
                                            @endphp
                                            @foreach($excas as $exca => $unit)
                                            <option>{{$exca}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <canvas id="grafik_shift_{{strtolower($shift->name)}}" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            @endforeach
        </div>
    </div>
</div>

<div class="modal fade" id="modal__detail-problem" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Problem</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="empty__state" style="display:none">
                    <div style="text-align:center">
                        <i class="fa fa-spin fa-spinner"></i>
                    </div>
                </div>
                <div id="detail_problem" style="display:none">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>PROBLEM</th>
                                    <th>IN</th>
                                    <th>OUT</th>
                                    <th>HOURMETER</th>
                                    <th>KILOMETER</th>
                                    <th>LOKASI</th>
                                    <th>KET</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('/css/fixedHeader.dataTables.min.css') }}">
{{-- <link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}"> --}}
<link rel="stylesheet" href="{{asset('/css/Chart.css')}}" integrity="sha256-IvM9nJf/b5l2RoebiFno92E5ONttVyaEEsdemDC6iQA=" crossorigin="anonymous" />
<style>
    td.has-problem {
        background: #ff5e5e;
        color: white;
        cursor: pointer;
    }
</style>
@endpush
@push('footer')
{{-- <script src="{{asset('js/jquery-ui.min.js')}}"></script> --}}
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
<script src="{{asset('js/laporan.js')}}"></script>
<script src="{{asset('/js/Chart.bundle.min.js')}}" integrity="sha256-xKeoJ50pzbUGkpQxDYHD7o7hxe0LaOGeguUidbq6vis=" crossorigin="anonymous"></script>
<script src="{{asset('/js/palette.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        function createDataset(){

        }
        
        function makeChart(res){
            var name = 'grafik_shift_'+res.shift
            var ctx = document.getElementById(name)
            var houlers = Object.keys(res.data)
            console.log("TCL: colors -> houlers.length", houlers.length)
            console.log("TCL: colors -> palette('tol', houlers.length)", palette('tol', houlers.length))
            var colors = palette(['tol', 'qualitative'], houlers.length).map(function(hex) {
                return '#' + hex ;
            })
            var datasets = houlers.map(function(houler_id, index){
                return {
                    label: houler_id,
                    data: Object.keys(res.data[houler_id]).map((clock) => res.data[houler_id][clock].total_produksi),
                    borderWidth: 1,
                    backgroundColor: colors[index]
                }
            })

            var data = {
                labels: res.clocks,
                datasets: datasets,
            }

            var options = {
                legend: {
                    display: true
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                    }]
                }
            }

            if(window['chart_'+name] !== undefined){
                window['chart_'+name].destroy()
            }

            window['chart_'+name] = new Chart(ctx, {
                type: 'line',
                data: data,
                options: options
            });
        }
        
        function getData(shift){
            var params = {};
            if(shift){
                params = getFilterByShift(shift)
            }
            $.ajax({
                method: 'GET',
                url: '_grafik',
                data: params,
                success: function(response){
                    response.map(function(data){
                        makeChart(data)
                    })
                }
            })
        }

        getData()
        
        function getFilterByShift(shift){
            var content = $('#grafik_'+shift)
            return {
                houler_id: content.find('.select__unit').val(),
                loader_id: content.find('.select__loader').val(),
                shift: shift
            }
        }
        
        $('.select__unit').select2({
            width: '100%',
            minimumInputLength: -1,
            placeholder: 'Pilih Unit',
            allowClear: true,
            multiple: true
        })
        
        $('.select__loader').select2({
            width: '100%',
            minimumInputLength: -1,
            placeholder: 'Pilih Exca',
            allowClear: true,
        })

        var temp_select_unit = [];
        
        $('.select__unit').on('change', function(){
            var shift = $(this).data('shift')
            var value = $(this).val()

            if(value.length == 0 && temp_select_unit.length == 0){
                return;
            }

            getData(shift)
            temp_select_unit = value
        })
        
        $('.select__loader').on('change', function(){
            var shift = $(this).data('shift')
            getData(shift)
        })
        
        $('.has-problem').tooltip({title: 'asdasdas', placement:'right'})

        var modelDetailProblem = $('#modal__detail-problem')
        var emptyState = $('#empty__state')
        var detailProblem = $('#detail_problem')

        function createContent(data){
            var tbody = detailProblem.find('tbody')
            var html = data.map(function(problem){
                return `
                <tr>
                    <td>${problem.problem_name}</td>
                    <td>${problem.hour_awal}</td>
                    <td>${problem.hour_akhir}</td>
                    <td>${problem.hourmeter}</td>
                    <td>${problem.kilometer}</td>
                    <td>${problem.location}</td>
                    <td>${problem.note}</td>
                </tr>
                `
            }).join('')

            tbody.html(html)
            detailProblem.show()
        }

        $('.has-problem').click(function(){
            var _el = $(this)
            emptyState.show();
            detailProblem.hide();
            $.ajax({
                method: 'GET',
                url: '_problems',
                data: {setup: _el.data('setup'), unit_category: _el.data('type'), unit_id: _el.data('unit'), hour: _el.data('hour')},
                success: function(response){
                    emptyState.hide()
                    createContent(response)
                },
                error: function(response){
                    emptyState.hide()
                    console.log("TCL: response", response.responseJSON)
                    
                }
            })
        })

        $('#filterDisposal').change(function(){
            var disposalID = $(this).val()
            window.location.href = "{{url()->current()}}?disposal="+ disposalID
        })
    })
</script>
@endpush

@endsection
