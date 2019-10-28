<button class="btn btn-primary btn-sm" onclick="document.getElementById('syncDisposal').submit()"><i class="fa fa-exchange"></i> Resync</button>
<form id="syncDisposal" method="POST" action="{{route('disposal.sync', $disposal)}}">
    @csrf
</form>