@if(session("success"))
<div class="alert alert-success">
    {{session('success')}}
</div>
@endif

@if(session("errors"))
@if(is_string($errors))
<div class="alert alert-danger">
    {!!session('errors')!!}
</div>
@endif
@endif

@if(session("error"))
<div class="alert alert-danger">
    {!!session('error')!!}
</div>
@endif