{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Daily')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="pull-right">
                <a href="{{route('report.record-daily')}}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
                <div class="btn-group" role="group" aria-label="First group">
                    <a class="btn btn-primary" href="{{route('report.record-daily.detail-prod', $date)}}">Produksi</a>
                    <button type="button" class="btn btn-secondary">Ritasi</button>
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
            $collect_ritase_loader = collect();
            @endphp
            <div class="card">
                <div class="card-header">
                    Shift {{$shift->name}}
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Total Unit</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->units()->count() : 0}}</dd>
                        <dt class="col-sm-3">Total Ritase</dt>
                        <dd class="col-sm-9">{{$setup ? $setup->total_ritasi : 0}}</dd>
                    </dl>
                    <br>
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
                                $collect_ritase = collect();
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
                                    $totalPerHour = $units->sum(function($unit) use($hour_awal) { return $unit->getTotalRitasi($hour_awal); });
                                    $collect_ritase->push($totalPerHour);
                                    @endphp
                                    <td>{{$totalPerHour}}</td>
                                    @endfor
                                    @php
                                    $total_ritase_loader = round($collect_ritase->sum());
                                    $collect_ritase_loader->push($total_ritase_loader);
                                    @endphp
                                    <td>{{$total_ritase_loader}}</td>
                                    <td>{{round($collect_ritase->avg())}}</td>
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
                                    @endphp
                                    <td>{{$unit->getTotalRitasi($hour_awal)}}</td>
                                    @endfor
                                    <td>{{$unit->getTotalRitasi()}}</td>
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
                                    <td>{{$collect_ritase_loader->sum()}}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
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
@endpush
@push('footer')
<script src="{{asset('js/jquery-ui.min.js')}}"></script>
<script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{asset('/js/jszip.min.js') }}"></script>
<script src="{{asset('js/laporan.js')}}"></script>
<script>
@endpush

@endsection
