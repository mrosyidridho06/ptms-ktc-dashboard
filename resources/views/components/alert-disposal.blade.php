@if(\App\Models\Disposal::count() == 0)
<div class="alert alert-danger">
    Silahkan tambahkan disposal terlebih dahulu <a href="{{route('disposal.create')}}" class="btn btn-sm btn-primary">Tambah Disposal</a>
</div>
@endif