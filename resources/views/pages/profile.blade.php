@extends('layouts.app')
@section('title', 'Profil ' . $user->name)
@section('content')
<div class="container" id="page__select-disposal">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="title">Profil</h1>
            @if(session("success"))
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> {!!session('success')!!}
            </div>
            @endif
            <div class="card">
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div style="display:flex; justify-content: center; flex-direction: column; text-align:center; align-items: center">
                                    <div id="image__profile" style="background-image: url({{$user->image}})"></div>
                                    <div>
                                        <a href="#" id="change_photo">Ganti Foto</a>
                                        <input type="file" name="photo" id="" style="display:none">
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Nama</label>
                                    <input type="text" name="name" value="{{$user->name}}" class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="text" name="email" value="{{$user->email}}" class="form-control @error('email') is-invalid @enderror">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Username</label>
                                    <input type="text" name="username" value="{{$user->username}}" class="form-control @error('username') is-invalid @enderror">
                                    @error('username')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <br>
                                <h3 class="title">Ganti Password</h3>
                                <div class="form-group">
                                    <label for="">Password</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group" id="c_password" style="display:none">
                                    <label for="">Konfirmasi Password</label>
                                    <input type="password" name="c_password" class="form-control @error('c_password') is-invalid @enderror">
                                    @error('c_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer" style="text-align:right">
                        <button class="btn btn-primary">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('header')
<style>
    #image__profile {
        height: 250px;
        width: 250px;
        border: 1px solid;
        margin: 5px;
        background-size: cover;
    }
</style>
@endpush

@push('footer')
<script>
    jQuery(document).ready(function(){
        $('input[name=password]').keyup(function(){
            if($(this).val()){
                $('#c_password').show()
            }else{
                $('#c_password').hide()
            }
        })

        $('#change_photo').click(function(e){
            e.preventDefault()
            $('input[name=photo]').click()
        })

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    $('#image__profile').css('background-image', 'url('+e.target.result+')');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        $('input[name=photo]').change(function(){
            readURL(this)
        })
    })
</script>
@endpush