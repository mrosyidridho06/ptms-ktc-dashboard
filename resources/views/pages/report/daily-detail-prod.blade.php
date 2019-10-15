{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Daily')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="pull-right">
                <a href="{{route('report.record-daily')}}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
                <div class="btn-group" role="group" aria-label="First group">
                    <button type="button" class="btn btn-secondary">Produksi</button>
                    <a class="btn btn-primary" href="{{route('report.record-daily.detail-rit', $date)}}">Ritasi</a>
                </div>
            </div>
            <h1 class="title">Record Daily {{$setups->first()->date}}</h1>
            @foreach($shifts as $shift)
            @php
            $setup = $setups->where('shift', strtolower($shift->name))->first();
            $start = \Carbon\Carbon::parse($shift->start);
            $end = \Carbon\Carbon::parse($shift->end);
            if($start->gte($end)){
                $end = $end->addDays();
            }
            $diff = $start->diffInHours($end);
            $collect_production_loader = collect();
            $list_clocks = [];
            $list_produksi = [];
            @endphp
            <div class="card">
                <div class="card-header">
                    Shift {{$shift->name}}
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Total Unit</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->units()->count() : 0}}</dd>
                        <dt class="col-sm-3">Total Production</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->total_production : 0}}</dd>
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
                                        @forelse($setup ? $setup->units->groupBy('loader_id') : [] as $loader => $units)
                                        @php
                                        $first_unit = $units->first();
                                        $start = \Carbon\Carbon::parse($shift->start);
                                        $end = \Carbon\Carbon::parse($shift->end);
                                        if($start->gte($end)){
                                            $end = $end->addDays();
                                        }
                                        $collect_production = collect();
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
                                            $totalPerHour = $units->sum(function($unit) use($hour_awal) { return $unit->getTotalProduction($hour_awal); });
                                            $collect_production->push($totalPerHour);
                                            @endphp
                                            <td>{{$totalPerHour}}</td>
                                            @endfor
                                            @php
                                            $total_production_loader = round($collect_production->sum());
                                            $collect_production_loader->push($total_production_loader);
                                            @endphp
                                            <td>{{$total_production_loader}}</td>
                                            <td>{{round($collect_production->avg())}}</td>
                                        </tr>
            
            
                                        
                                        @foreach($units as $unit)
                                        @php
                                        $first_unit = $units->first();
                                        $start = \Carbon\Carbon::parse($shift->start);
                                        $end = \Carbon\Carbon::parse($shift->end);
                                        if($start->gte($end)){
                                            $end = $end->addDays();
                                        }
                                        @endphp
                                        <tr>
                                            <td colspan="5"></td>
                                            <td>{{$unit->houler_id}}</td>
                                            @for($i=0; $i<$diff; $i++)
                                            @php
                                            $hour_awal = $i == 0 ? $start : $start->addHours();
                                            $hour_akhir = \Carbon\Carbon::parse($hour_awal)->addHours();
                                            $produksi = $unit->getTotalProduction($hour_awal);
                                            array_push($list_produksi, $produksi);
                                            @endphp
                                            <td>{{$produksi}}</td>
                                            @endfor
                                            <td>{{$unit->getTotalProduction()}}</td>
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
                                            <td>{{$collect_production_loader->sum()}}</td>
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
                                        <select name="" id="" class="form-control select__unit" data-shift="{{$shift->name}}">
                                            <option value=""></option>
                                            @foreach($setup->units ?? [] as $unit)
                                            <option>{{$unit->houler_id}}</option>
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

@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('/css/fixedHeader.dataTables.min.css') }}">
<link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
<link rel="stylesheet" href="{{asset('/css/Chart.css')}}" integrity="sha256-IvM9nJf/b5l2RoebiFno92E5ONttVyaEEsdemDC6iQA=" crossorigin="anonymous" />
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
<script src="{{asset('js/laporan.js')}}"></script>
<script src="{{asset('/js/Chart.bundle.min.js')}}" integrity="sha256-xKeoJ50pzbUGkpQxDYHD7o7hxe0LaOGeguUidbq6vis=" crossorigin="anonymous"></script>
<script>
    jQuery(document).ready(function(){
        function makeChart(res){
            var name = 'grafik_shift_'+res.shift
            console.log("TCL: makeChart -> name", name)
            var ctx = document.getElementById(name)
            var data = {
                labels: Object.keys(res.data),
                datasets: [{
                    data: Object.keys(res.data).map((clock) => res.data[clock].total_produksi),
                    borderWidth: 1,
                    backgroundColor: 'rgba(52,144,220,0.9)',
                }],
            }

            var options = {
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }

            if(window['chart_'+name] !== undefined){
                window['chart_'+name].destroy()
            }

            window['chart_'+name] = new Chart(ctx, {
                type: 'bar',
                data: data,
                options: options
            });
        }
        
        function getData(houlerID, shift){
            var params = {};
            if(houlerID){
                params.houler_id = houlerID
                params.shift = shift
            }
            $.ajax({
                method: 'GET',
                url: '_data',
                data: params,
                success: function(response){
                    response.map(function(data){
                        makeChart(data)
                    })
                }
            })
        }

        getData()
        
        $('.select__unit').select2({
            width: '100%',
            minimumInputLength: -1,
            placeholder: 'Pilih Unit',
            allowClear: true
        })

        $('.select__unit').on('change', function(){
            var shift = $(this).data('shift')
            getData($(this).val(), shift)
        })
    })
</script>
@endpush

@endsection
