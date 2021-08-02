{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('title', 'Record Hourly Production')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Record Hourly Production Overburden</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Date</td>
                                    <td>:</td>
                                    <td><input id="filterDate" type="text" name="" id="" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Shift</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterShift" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            <option value="day">Day</option>
                                            <option value="night">Night</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Disposal</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterDisposal" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($disposals as $disposal)
                                            <option value="{{$disposal->id}}" data-content="{{$disposal->toJson()}}">{{$disposal->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-4">
                            <table class=w-100>
                                <tr>
                                    <td>PIT</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterPIT"  class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($pits as $pit)
                                            <option value="{{$pit->pit}}">PIT {{$pit->pit}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>BLOK</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterBLOK" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($bloks as $blok)
                                            <option>{{$blok->blok}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Distance</td>
                                    <td>:</td>
                                    <td>
                                        <input type="number" name="" id="filterDistance" class="form-control">
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class="w-100">
                                <tr>
                                    <td>Loader</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterLoader" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($loaders as $loader)
                                            <option value="{{$loader->id_exc}}">{{$loader->id_exc}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Operator Loader</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="filterOperator" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($operators as $operator)
                                            <option value="{{$operator->id}}">{{$operator->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Loaded (BCM)</td>
                                    <td>:</td>
                                    <td><input id="filterBCM" type="number" name="" id="" class="form-control"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="xlsx"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-report="hourly" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button>
                    <div class="float-right">
                        <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button>
                        <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                    </div>
                    <br>
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__report-hourly">
                        <thead class="thead-dark">
                            <tr>
                                <th>NO</th>
                                <th>SUPERVISOR</th>
                                <th>SUPERVISOR ID</th>
                                <th>FOREMAN</th>
                                <th>FOREMAN ID</th>
                                <th>PIT</th>
                                <th>BLOCK</th>
                                <th>DUMPING</th>
                                <th>TIPE EXCA</th>
                                <th>ID EXCA</th>
                                <th>NAMA OPR.</th>
                                <th>OPERATOR ID</th>
                                <th>TIPE</th>
                                <th>ID HOULER</th>
                                <th>NAMA DRIVER</th>
                                <th>DRIVER ID</th>
                                <th>SHIFT</th>
                                <th>JAM</th>
                                <th>DATE IN DISPOSAL</th>
                                <th>RET</th>
                                <th>JARAK</th>
                                <th>VESSEL</th>
                                <th>BCM</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="19">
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
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="detailRitasi" tabindex="-1" role="dialog" aria-labelledby="detailRitasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="detailRitasiLabel">Detail Ritasi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <dl class="row">
                <dt class="col-sm-3">DATE</dt>
                <dd class="col-sm-9" id="detail__date"></dd>
                <dt class="col-sm-3">HOULER</dt>
                <dd class="col-sm-9" id="detail__houler"></dd>
                <dt class="col-sm-3 text-truncate">DRIVER</dt>
                <dd class="col-sm-9" id="detail__driver"></dd>
                <dt class="col-sm-3">LOADER</dt>
                <dd class="col-sm-9" id="detail__loader"></dd>
                <dt class="col-sm-3">OPERATOR</dt>
                <dd class="col-sm-9" id="detail__operator"></dd>
                <dt class="col-sm-3">RITASI</dt>
                <dd class="col-sm-9" id="detail__ritasi"></dd>
            </dl>
            <table id="table__detail" class="table display compact table-striped table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>NO</th>
                        <th>FRONT LOADING</th>
                        <th>VESSEL</th>
                        <th>DISTANCE</th>
                        <th>TIME</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
<script src="{{asset('js/laporan.js')}}"></script>
{{-- <script>
    jQuery(document).ready(function(){
        $('#table__report-hourly').DataTable({
            scrollX: true
        })
    })
</script> --}}
@endpush

@endsection
