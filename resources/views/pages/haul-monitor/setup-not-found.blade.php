@extends('layouts.app')
@section('title', 'Setup Unit')
@section('content')
<div class="container" id="page__setup">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="float-right">
            </div>
            <div class="float-right">
                <a href="{{url()->previous()}}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
            <h1 class="title">Setup</h1>
            <div class="card">
                <div class="card-body">
                    <h3 class="title">
                        Administrator / CCR belum melalukan setup pada shift ini
                        <br>
                        <br>
                        <a href="{{url()->previous()}}" class="btn btn-secondary">Kembali</a>
                        <button class="btn btn-primary" id="refresh"><i class="fa fa-refresh"></i> Reload</button>
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
@push('footer')
<script src="{{asset('/js/jquery.dataTables.min.js')}}"></script>
<script>
    jQuery(document).ready(function(){
        setTimeout(function(){
            window.location.reload()
        }, 10000)

        $('#refresh').click(function(){
            window.location.reload()
        })
    })
</script>
@endpush

@endsection
