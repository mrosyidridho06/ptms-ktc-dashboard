@extends('errors::minimal')

@section('title', __('Forbidden'))
@section('code', '403')
@section('message')
{{__('Anda tidak memiliki akses ke halamain ini' ?: 'Forbidden')}} <a href="{{url()->previous()}}">Kembali</a>
@endsection
