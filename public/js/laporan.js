(function($){
    var getFilterValue = function(){
        var periode = $('#filterDate').data("daterangepicker")

        return {
            shift: $('#filterShift').val(),
            start_date: periode.startDate.format('DD-MM-Y'),
            end_date: periode.endDate.format('DD-MM-Y'),
            disposal_id: $('#filterDisposal').val(),
            pit: $('#filterPIT').val(),
            blok: $('#filterBLOK').val(),
            distance: $('#filterDistance').val(),
            loader_id: $('#filterLoader').val(),
            bcm: $('#filterBCM').val(),
            operator_id: $('#filterOperator').val() 
        }
    }
    
    var exportReport = function(typeReport, typeDocument){
        var filters = getFilterValue();
        var params = '';
        Object.keys(filters).map(function(key, index){
            if(filters[key] !== ''){
                params += '&'+key+'='+filters[key]
            }
        })
        var url = window.location.pathname+'?export='+typeDocument + params
        window.location.replace(url)
        
    }
    
    // var onSelectFilterArea = function(){
    //     var data = $(this).find(':selected').data('content');
    //     console.log("TCL: onSelectFilterArea -> data", data)
        
    //     if(data == undefined){
    //         $('#filterDisposal').val('').trigger('change')
    //         $('#filterFrontLoading').val('')
    //         $('#filterDistance').val('')
    //         return
    //     }
        
    //     $('#filterDisposal').val(data.disposal_id).trigger('change')
    //     $('#filterFrontLoading').val(data.front_loading)
    //     $('#filterDistance').val(data.distance)
    // }

    function _handleCreateReportHourly(){
        var buttonDetailRitasi = (data) => {
            return '<button data-toggle="modal" data-target="#detailRitasi" class="btn btn-sm btn-primary show__detail_ritasi" data-content=\''+JSON.stringify(data)+'\'><i class="fa fa-eye"></i> Detail Ritasi</button>'
        }

        var createDataTableHourly = function(){
            console.log('asdasdasd');
            return $('#table__report-hourly').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                "scrollCollapse": true,
                ajax: {
                    url: '/report/hourly',
                    data: function(data){
                        console.log("TCL: createDataTableHourly -> data", data)
                        data.filters = getFilterValue()
                    },
                    dataSrc: function(response){
                        var aggr = response.aggr
                        $('#totalRitasi').val(aggr.total_ritasi)
                        $('#totalProduksi').val(aggr.total_produksi)
                        $('#totalDistance').val(aggr.total_distance)
                        return response.data
                    }
                },
                order: [
                    [4, 'desc'],
                    [2, 'desc']
                ],
                dom: 'Bfrtip',
                searching: true,
                // buttons: [
                //     'excel',
                //     'pdf'
                // ],
                fixedHeader: {
                    header: true,
                    footer: true
                },
                iDisplayLength: 15,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                    // { data: 'row_number', name: 'row_number',orderable: false, searchable: false},
                    { data: 'supervisor', name:'supervisor' },
                    { data: 'supervisor_emp_id', name:'supervisor_emp_id' },
                    { data: 'foreman', name:'foreman' },
                    { data: 'foreman_emp_id', name:'foreman_emp_id' },
                    { data: 'pit', name:'pit' },
                    { data: 'blok', name:'blok' },
                    { data: 'disposal', name:'disposal' },
                    { data: 'loader_model', name:'loader_model' },
                    { data: 'loader_id', name:'loader_id' },
                    { data: 'operator', name:'operator' },
                    { data: 'operator_emp_id', name:'operator_emp_id' },
                    { data: 'houler_model', name:'houler_model' },
                    { data: 'houler_id', name:'houler_id' },
                    { data: 'driver', name:'driver' },
                    { data: 'driver_emp_id', name:'driver_emp_id' },
                    { data: 'shift', name:'shift' },
                    { data: 'time', name:'time' },
                    { data: 'date_in_disposal', name:'date_in_disposal' },
                    { data: 'ritasi', name:'ritasi' },
                    { data: 'distance', name:'distance' },
                    { data: 'vessel', name:'vessel' },
                    { data: 'bcm', name:'bcm' },
                    { data: 'action', render: (data, type, row) => buttonDetailRitasi(row), searchable: false },
                ]
            })
        }

        var showModalRitasi = function(){
            var data = $(this).data('content');
            console.log("TCL: showModalRitasi -> data", data)
            var url = '/report/hourly/detail?houler_id='+data.houler_id+'&date_in_disposal=' + data.date_in_disposal + '&time=' + data.time + '&disposal_id=' + data.disposal_id +'&pit=' + data.pit + '&blok='  + data.blok

            console.log("TCL: showModalRitasi -> url", url)
            $("#detail__date").html(data.date_in_disposal)
            $('#detail__houler').html(data.houler_id)
            $('#detail__driver').html(data.driver)
            $('#detail__loader').html(data.loader_id)
            $('#detail__operator').html(data.operator)
            $('#detail__ritasi').html(data.ritasi)

            if(window.detail){
                window.detail.ajax.url(url).load();
                return
            }

            var renderFrontLoading = function(a,b,data){
                return "PIT " + data.pit + ' BLOK ' + data.blok;
            }
            
            window.detail = $('#table__detail').DataTable({
                processing: true,
                serverside: true,
                scrollX: true,
                "scrollCollapse": true,
                ajax: url,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                    { data: 'front_loading', render: renderFrontLoading },
                    { data: 'vessel', name:'vessel' },
                    { data: 'distance', name: 'distance' },
                    { data: 'time', name:'time' },
                ]

            })
        }
        

        window.dtTable = createDataTableHourly()
        
        dtTable.on('draw.dt', function(){
            $('.show__detail_ritasi').on('click', showModalRitasi)
        })

    }

    function _handleCreateReportTimesheet(){
        window.dtTable = $('#table__report-timesheet').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            "scrollCollapse": true,
            ajax: {
                url: '/haul-monitor/_index',
                data: function(data){
                    data.filters = getFilterValue()
                    data.report = true
                },
                dataSrc: function(response){
                    var aggr = response.aggr
                    $('#totalRitasi').val(aggr.total_ritasi)
                    $('#totalProduksi').val(aggr.total_produksi)
                    $('#totalDistance').val(aggr.total_distance)
                    return response.data
                }
            },
            order: [
                // [1, 'desc'],
                [3, 'asc'],
            ],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                {data:'supervisor', name: 'supervisor'},
                {data:'foreman', name: 'foreman'},
                {data:'pit', name: 'pit'},
                {data:'blok', name: 'blok'},
                {data:'disposal', name: 'disposal'},
                {data:'loader_model', name: 'loader_model'},
                {data:'loader_id', name: 'loader_id'},
                {data:'operator', name: 'operator '},
                {data:'houler_model', name: 'houler_model '},
                {data:'houler_id', name: 'houler_id '},
                {data:'driver', name: 'driver '},
                {data:'shift', name: 'shift '},
                {data:'time', name: 'time '},
                {data:'date_in_disposal', name: 'date_in_disposal '},
                {data:'distance', name: 'distance '},
                {data:'vessel', name: 'vessel '},
            ]
        })

    }
    
    $(document).ready(function(){
        $('#filterDate').daterangepicker()
        
        // $('#filterDate').on('change', searchReportHourly)

        $('[data-toggle=export]').on('click', function(){
            exportReport($(this).data('report'), $(this).data('type'))
        })


        $('#filterButton').click(function(){
            window.dtTable.ajax.reload()
        })
        // $("#filterArea").on('change', onSelectFilterArea)

        if($('#table__report-hourly').length){
            _handleCreateReportHourly()
        }

        if($('#table__report-timesheet').length){
            _handleCreateReportTimesheet()
        }

        $('select').select2({
            width: '100%',
        })
    })
}(jQuery))