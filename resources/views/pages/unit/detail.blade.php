@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
                <a href="{{route('unit.index')}}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <h1 class="title">{{$unit->name}}</h1>
            <div id="alert__component" class="alert alert-danger" style="display:none"></div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td style="width: 250px">Nama</td>
                            <td style="width: 10px">:</td>
                            <td>{{$unit->name}}</td>
                        </tr>
                        <tr>
                            <td>Tag</td>
                            <td style="width: 10px">:</td>
                            <td><kbd>{{$unit->tag}}</kbd></td>
                        </tr>
                        <tr>
                            <td>Kode Unit</td>
                            <td style="width: 10px">:</td>
                            <td>{{$unit->code}}</td>
                        </tr>
                        <tr>
                            <td>Jenis</td>
                            <td style="width: 10px">:</td>
                            <td>{{$unit->type}}</td>
                        </tr>
                        <tr>
                            <td>Produksi (BCM)</td>
                            <td style="width: 10px">:</td>
                            <td>{{$unit->loaded}}</td>
                        </tr>
                    </table>
                    @php $area = $unit->area; @endphp
                    <h4>Area</h4>
                    <table class="table table-sm">
                        <tr>
                            <td style="width: 250px">Nama</td>
                            <td style="width: 10px">:</td>
                            <td>{{$area->name}}</td>
                        </tr>
                        <tr>
                            <td style="width: 250px">Disposal</td>
                            <td style="width: 10px">:</td>
                            <td>{{$area->disposal->name}}</td>
                        </tr>
                        <tr>
                            <td>Loading Point</td>
                            <td style="width: 10px">:</td>
                            <td>{{$area->front_loading}}</td>
                        </tr>
                        <tr>
                            <td>Jarak</td>
                            <td style="width: 10px">:</td>
                            <td>{{$area->distance}}</td>
                        </tr>
                    </table>

                    @php $supir = $unit->drivers; @endphp
                    <h4>Supir</h4>
                    <table id="table__list_shift" class="table">
                        @foreach (\App\Models\Shift::all() as $shift)
                        <tr>
                            <td style="width: 250px">{{$shift->name}} <div class="pull-right"><b>{{$shift->start}}-{{$shift->end}}</b></div></td>
                            <td style="width: 10px">:</td>
                            <td>{{$unit->{'driver'.$shift->name}->name}}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('footer')
<script src="{{asset('js/unit.js')}}"></script>
@endpush
