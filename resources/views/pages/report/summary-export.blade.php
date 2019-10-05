<table>
    <thead style="background:black">
        <tr>
            @foreach($positions as $position)
            @if($position == 'driver')
            <th>{{strtoupper($position)}}</th>
            <th>UNIT</th>
            <th>RET</th>
            <th>BCM</th>
            <th></th>
            <th></th>
            @else
            <th>{{strtoupper($position)}}</th>
            <th>RET</th>
            <th>BCM</th>
            <th></th>
            <th></th>
            @endif
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($datas as $data)
        <tr>
            @foreach($data as $td)
            <td>{{$td}}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>