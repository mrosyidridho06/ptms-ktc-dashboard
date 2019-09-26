@if(session("success"))
<div class="alert alert-success">
    <i class="fa fa-check-circle"></i> {!!session('success')!!}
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