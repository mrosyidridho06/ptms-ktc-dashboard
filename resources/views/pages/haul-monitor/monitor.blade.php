{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                {{-- <select name="" id="" class="form-control" style="display:inline-block; width: auto">
                    <option value="">Periode</option>
                    <option value="">Disposal B</option>
                </select> --}}
                <select name="disposal" id="disposal" class="form-control" style="display:inline-block; width: auto">
                    @foreach($disposals as $disposal)
                    <option value="{{$disposal->id}}" data-content={{$disposal->host}} @if(request()->query('disposal') == $disposal->id) selected @endif>{{$disposal->name}}</option>
                    @endforeach
                </select>
            </div>
            <h1 class="title">Haul Monitor</h1>
            <div class="card">
                <div class="card-body">
                    @if($selected_disposal)
                    <dl class="row">
                        <dt class="col-sm-3">Disposal</dt>
                        <dd class="col-sm-9">{{$selected_disposal->name ?? ''}}</dd>
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9"><span id="" class="text-success">Terhubung</span></dd>
                        {{-- <dd class="col-sm-9"><span id="status_text" class="text-danger">Berhenti</span></dd> --}}
                    </dl>
                    <button class="btn btn-primary" id="start_scan" disabled><i class="fa fa-play"></i> Mulai Scan</button>
                    <button class="btn btn-danger" id="stop_scan" style="display:none"><i class="fa fa-stop"></i> Berhenti</button>
                    <button class="btn btn-primary" id="sync_button" style="display:none"><i class="fa fa-exchange"></i> SYNC</button>
                    {{-- <div class="float-right">
                        <button type="button" class="btn btn-primary"><i class="fa fa-print"></i> CETAK</button>
                        <button type="button" class="btn btn-primary"><i class="fa fa-cloud-download"></i> EXPORT</button> --}}
                        {{-- <div class="btn-group" role="group" aria-label="Basic example">
                        </div>  --}}
                    {{-- </div> --}}
                    <br>
                    <br>
                    <input type="text" class="form-control" placeholder="Search...">
                    <br>
                    <table class="table display compact table-striped table-bordered" id="haulMonitor">
                        <thead class="thead-dark">
                            <tr>
                                <th>UNIT HAULER</th>
                                <th>DATE IN DISPOSAL</th>
                                <th>DRIVER</th>
                                <th>FRONT LOADING</th>
                                <th>LOADED (BCM)</th>
                                <th>UNIT LOADER</th>
                                <th>UNIT OPERATOR</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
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


@push('header')
<link rel="stylesheet" href="{{asset('/css/jquery.dataTables.min.css')}}">
@endpush
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('js/haul-monitor.js')}}"></script>
@endpush

@endsection
