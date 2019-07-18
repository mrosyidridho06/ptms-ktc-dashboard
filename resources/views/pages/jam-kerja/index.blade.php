{{-- {{dd(gethostname())}} --}}
@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Pengaturan Jam Kerja</h1>
            @if(session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>
            @endif
            <div class="card">
                <form action="{{route('jam-kerja.index')}}" method="POST">
                    @csrf
                    <div class="card-body">
                        <table id="table__list_shift" class="table">
                            @foreach ($shifts as $shift)
                            <tr>
                                <td>{{$shift->name}}</td>
                                <td>:</td>
                                <td><input type="text" name="{{$shift->id}}[]" id="" class="form-control timepicker" value="{{$shift->start}}"></td>
                                <td><input type="text" name="{{$shift->id}}[]" id="" class="form-control timepicker" value="{{$shift->end}}"></td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('header')
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
@endpush
@push('footer')
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script>
    $(document).ready(function(){
        $('.timepicker').timepicker({
            timeFormat: 'HH:mm',
            interval: 60,
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });
    })
</script>
@endpush
@endsection
