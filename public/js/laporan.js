(function($){
    var searchReportHourly = function(){
        var filterable = {
            'filterSearch': [3],
            'filterOperator': [5],
            'filterDistance': [8]
        }

        var q = hourly
        
        Object.keys(filterable).map(function(key){
            var value = $('#'+key).val()
            console.log("TCL: searchReportHourly -> value", value)
                console.log("TCL: searchReportHourly -> filterable[value]", filterable[key])
                q = q.columns(filterable[key]).search(value)
        })
        q.draw()
    }

    function _handleCreateReportHourly(){
        var buttonDetailRitasi = (data) => {
            return '<button data-toggle="modal" data-target="#detailRitasi" class="btn btn-sm btn-primary show__detail_ritasi" data-content=\''+JSON.stringify(data)+'\'><i class="fa fa-eye"></i> Detail Ritasi</button>'
        }

        var createDataTableHourly = function(){
            return $('#table__report-hourly').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '/report/hourly',
                    data: function(data){
                        var periode = $('#filterDate').data("daterangepicker")
                        data.filters = {
                            shift: $('#filterShift').val(),
                            start_date: periode.startDate.format('DD-MM-Y'),
                            end_date: periode.endDate.format('DD-MM-Y')
                        }
                    },
                    dataSrc: function(response){
                        var aggr = response.aggr
                        $('#totalRitasi').val(aggr.total_ritasi)
                        $('#totalProduksi').val(aggr.total_produksi)
                        $('#totalDistance').val(aggr.total_distance)
                        return response.data
                    }
                },
                order: [[4, 'desc']],
                dom: 'Bfrtip',
                searching: true,
                buttons: [
                    'excel',
                    'pdf'
                ],
                fixedHeader: {
                    header: true,
                    footer: true
                },
                iDisplayLength: 15,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                    { data: 'hour', name:'hour' },
                    { data: 'date', name: 'date' },
                    { data: 'tag', name:'tag' },
                    { data: 'unit', name: 'unit' },
                    { data: 'operator', name: 'operator' },
                    { data: 'ritasi', name: 'ritasi' },
                    { data: 'distance', name: 'distance' },
                    { data: 'loaded', name: 'loaded' },
                    { data: 'action', render: (data, type, row) => buttonDetailRitasi(row), searchable: false },
                ]
            })
        }

        var showModalRitasi = function(){
            var data = $(this).data('content');
            var url = '/report/hourly/' + data.row_number
            console.log("TCL: showModalRitasi -> url", url)
            $("#detail__tag").html(data.tag)
            $('#detail__operator').html(data.operator)
            $('#detail__unit').html(data.unit)

            if(window.detail){
                window.detail.ajax.url(url).load();
                return
            }
            
            window.detail = $('#table__detail').DataTable({
                processing: true,
                serverside: true,
                ajax: url,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                    { data: 'tag', name:'tag' },
                    { data: 'front_loading', name:'front_loading' },
                    { data: 'loaded', name: 'loaded' },
                    { data: 'distance', name:'distance' },
                    { data: 'date_in_disposal', name: 'date_in_disposal' }
                ]

            })
        }
        
        var onSelectFilterArea = function(){
            var data = $(this).find(':selected').data('content');
            
            if(data == undefined){
                $('#filterDisposal').val('').trigger('change')
                $('#filterFrontLoading').val('')
                $('#filterDistance').val('')
                return
            }
            
            $('#filterDisposal').val(data.disposal_id).trigger('change')
            $('#filterFrontLoading').val(data.front_loading)
            $('#filterDistance').val(data.distance)
        }

        var exportData = 
        
        $('#filterButton').click(searchReportHourly)
        $('#filterDate').daterangepicker()
        $("#filterArea").on('change', onSelectFilterArea)
        $('[data-toggle=export]').on('click', exportData)
        
        window.hourly = createDataTableHourly()
        
        hourly.on('draw.dt', function(){
            $('.show__detail_ritasi').on('click', showModalRitasi)
        })

    }

    function _handleCreateReportTimesheet(){
        window.timesheet = $('#table__report-timesheet').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/haul-monitor/_index',
            order: [[4, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'tag' },
                { data: 'driver' },
                { data: 'unit_name', name: 'unit_name' },
                { data: 'disposal_name' },
                { data: 'front_loading', name: 'front_loading' },
                { data: 'loaded', name: 'loaded' },
                { data: 'date_in_disposal', name: 'date_in_disposal' },
            ]
        })
    }
    
    $(document).ready(function(){
        if($('#table__report-hourly').length){
            _handleCreateReportHourly()
        }

        if($('#table__report-timesheet').length){
            _handleCreateReportTimesheet()
        }
    })
}(jQuery))