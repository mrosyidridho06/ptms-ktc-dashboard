{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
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
                                            <option value="pagi">Pagi</option>
                                            <option value="malam">Malam</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Project Area</td>
                                    <td>:</td>
                                    <td>
                                        <select id="filterArea" name="" id="" class="form-control">
                                            <option value="">Semua</option>
                                            @foreach($areas as $area)
                                            <option value="{{$area->id}}" data-content="{{$area->toJson()}}">{{$area->name}}</option>
                                            @endforeach
                                        </select>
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
                                        <select name="" id="" class="form-control">
                                            @php
                                            $loaders = ['DX700LC','EC750DL', 'EX1200-6'];
                                            @endphp
                                            @foreach($loaders as $loader)
                                            <option value="">{{$loader}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Operator Loader</td>
                                    <td>:</td>
                                    <td>
                                        <input type="text" name="" id="" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>PIT</td>
                                    <td>:</td>
                                    <td>
                                        <select name="" id="" class="form-control">
                                            <option value="">PIT 3</option>
                                            <option value="">PIT 2</option>
                                            <option value="">PIT 1</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class=w-100>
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
                                <tr>
                                    <td>Distance</td>
                                    <td>:</td>
                                    <td>
                                        <input type="text" name="" id="filterDistance" class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Loaded</td>
                                    <td>:</td>
                                    <td><input id="filterLoaded" type="text" name="" id="" class="form-control"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br>
                    <button class="btn-secondary" data-toggle="export" data-type="xlsx"><i class="fag fa-download"></i> Export to Excel</button>
                    <button class="btn-secondary" data-toggle="export" data-type="pdf"><i class="fa fa-download"></i> Export to PDF</button>
                    <div class="float-right">
                        <button class="btn btn-default"><i class="fa fa-undo"></i> Refresh</button>
                        <button class="btn btn-primary" id="filterButton"><i class="fa fa-search"></i> Filter</button>
                    </div>
                    <br>
                    <br>
                    <table class="table display compact table-striped table-bordered" id="table__report-hourly">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>SUPERVISOR</th>
                                <th>FOREMAN</th>
                                <th>PIT</th>
                                <th>BLOCK</th>
                                <th>DUMPING</th>
                                <th>TIPE EXCA</th>
                                <th>ID EXCA</th>
                                <th>NAMA OPR.</th>
                                <th>TIPE</th>
                                <th>ID HOULER</th>
                                <th>NAMA DRIVER</th>
                                <th>SHIFT</th>
                                <th>JAM</th>
                                <th>RET</th>
                                <th>JARAK</th>
                                <th>VESSEL</th>
                                <th>BCM</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $datas = [
                                [
                                    'exca' => 'EX870LCH-5G',
                                    'id_exca' => 1336,
                                    'opr' =>'BAMBANG WICAKSONO',
                                    'houlers' => [
                                        ['D16E', '2526', 'PROTOSIUS', '185', 16],
                                        ['D16E', '2530', 'YUDA', '185', 16],
                                        ['D16F', '2594', 'RIANTO', '185', 16],
                                    ]
                                ]
                            ];
                            @endphp
                            @foreach($datas as $data)
                                @for($i = 0; $i < count($data['houlers']); $i++)
                                    @php $no = 1; @endphp
                                    @foreach([7,8,9,10,12,13,14,15] as $jam)
                                        @php $ret = random_int(3,10); @endphp
                                        <tr>
                                            <td>{{$no}}</td>
                                            <td>FERDY</td>
                                            <td>SYAKHRONI</td>
                                            <td>3</td>
                                            <td>4</td>
                                            <td>DISPOSAL A</td>
                                            <td>{{$data['exca']}}</td>
                                            <td>{{$data['id_exca']}}</td>
                                            <td>{{$data['opr']}}</td>
                                            <td>{{$data['houlers'][$i][0]}}</td>
                                            <td>{{$data['houlers'][$i][1]}}</td>
                                            <td>{{$data['houlers'][$i][2]}}</td>
                                            <td>DAY</td>
                                            <td>{{$jam}}</td>
                                            <td>{{$ret}}</td>
                                            <td>{{$data['houlers'][$i][3]}}</td>
                                            <td>{{$data['houlers'][$i][4]}}</td>
                                            <td>{{$ret * $data['houlers'][$i][4]}}</td>
                                        </tr>
                                        @php $no++; @endphp
                                    @endforeach
                                @endfor
                            @endforeach
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <td colspan="9">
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
                        </tfoot> --}}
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
                <dt class="col-sm-3">TAG</dt>
                <dd class="col-sm-9" id="detail__tag"></dd>
                <dt class="col-sm-3 text-truncate">DRIVER</dt>
                <dd class="col-sm-9" id="detail__operator"></dd>
                <dt class="col-sm-3">UNIT HOULER</dt>
                <dd class="col-sm-9" id="detail__unit"></dd>
            </dl>
            <table id="table__detail" class="table display compact table-striped table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>NO</th>
                        <th>TAG</th>
                        <th>FRONT LOADING</th>
                        <th>LOADED</th>
                        <th>DISTANCE</th>
                        <th>DATE</th>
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
{{-- <script src="{{asset('js/laporan.js')}}"></script> --}}
<script>
    jQuery(document).ready(function(){
        $('#table__report-hourly').DataTable({
            scrollX: true
        })
    })
</script>
@endpush

@endsection
