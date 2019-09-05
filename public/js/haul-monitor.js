(function($){
    var disposal = $('#disposal');
    var host = $('#disposal').find(':selected').data('content')

    disposal.on('change', function(){
        var id = $(this).val();
        window.location.replace('/haul-monitor?disposal='+id)
    })
    
    console.log("mantapp")
    if(host){
        var socket = io.connect(host+'/tags')
    }
    
    var startMonitoring = function(){
        var button = $(this);
        // add spinner
        button.find('i').removeClass('fa-play').addClass('fa-spinner').addClass('fa-spin')
        $('#status_text').removeClass('text-danger').addClass('text-success').html('Monitoring...')
        socket.emit('monitor', {status: true})
    }
    
    var stopMonitoring = function(){
        socket.emit('monitor', {status: false})
        $('#status_text').removeClass('text-success').addClass('text-danger').html('Berhenti')
    }
    
    var syncHaulMonitoring = function(){
        socket.emit('sync')
    }
    
    function init(){
        var buttonStartScan = $('#start_scan');
        var buttonStopScan = $('#stop_scan');
        var buttonSync = $('#sync_button');

        var datatable = $('#haulMonitor').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: window.location.href,
                dataSrc: function(response){
                    var aggr = response.aggr
                    $('#totalRitasi').val(aggr.total_ritasi)
                    $('#totalProduksi').val(aggr.total_produksi)
                    $('#totalDistance').val(aggr.total_distance)
                    return response.data
                }
            },
            order: [[4, 'desc']],
            columns: [
                // { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                // { data: 'tag' },
                { data: 'unit_code' , name: 'unit_code'},
                { data: 'date_in_disposal', name: 'date_in_disposal' },
                { data: 'driver' },
                // { data: 'unit_name', name: 'unit_name' },
                // { data: 'disposal_name' },
                { data: 'front_loading', name: 'front_loading' },
                { data: 'loaded', name: 'loaded' },
                { data: 'unit_loader', render: () => '-' },
                { data: 'unit_operator', render: () => '-' },
            ]
        })
        console.log("TCL: init -> datatable", datatable)
        
        buttonStartScan.on('click', startMonitoring)
        buttonStopScan.on('click', stopMonitoring)
        buttonSync.on('click', syncHaulMonitoring)

        socket.on('connect', function(){
            console.log('connected')
            socket.emit('monitor', 'check')
            buttonStartScan.prop('disabled', false)
            $("#status_text").addClass('text-success').removeClass('text-danger').html('Berhasil terhubung ke disposal')
        })
        
        socket.on('scanned', function(response){
            console.log("TCL: init -> response", response)
            if(response.data.sync_status){
                buttonSync.show()
            }else{
                buttonSync.hide()
            }

            if(!response.data.sql_status){
                $('#status_text').addClass('text-danger').removeClass('text-success').html('Database Error')
                return
            }else{
                $('#status_text').removeClass('text-danger').addClass('text-success').html('Monitoring...')
            }

            if(buttonStartScan.is(':visible') && response.data.status && response.data.sql_status){
                $('#status_text').removeClass('text-danger').addClass('text-success').html('Monitoring...')
                buttonStartScan.hide()
                buttonStopScan.show()
            }
            datatable.draw()
        })

        socket.on('disconnect', function(){
            console.log('disconnect')
            buttonStartScan.show()
            buttonStartScan.find('i').addClass('fa-play').removeClass('fa-spinner').removeClass('fa-spin')
            $('#status_text').removeClass('text-success').addClass('text-danger').html('Berhenti')
            buttonStopScan.hide()
        })

        socket.on('monitor', function(response){
            console.log("TCL: init -> response", response)
            if(response.status == 'error'){
                $('#status_text').addClass('text-danger').removeClass('text-success').html(response.message)
                buttonStartScan.find('i').addClass('fa-play').removeClass('fa-spinner').removeClass('fa-spin')
                swal('Error', response.message, 'error')
                return;
            }
            
            if(response.data.status){
                $('#status_text').removeClass('text-danger').addClass('text-success').html('Monitoring...')
                buttonStartScan.hide()
                buttonStopScan.show()
            }else {
                buttonStartScan.show()
                buttonStartScan.find('i').addClass('fa-play').removeClass('fa-spinner').removeClass('fa-spin')
                $('#status_text').removeClass('text-success').addClass('text-danger').html('Berhenti')
                buttonStopScan.hide()
            }

            if(response.data.sync_status){
                buttonSync.show()
            }else{
                buttonSync.hide()
            }
        })

        socket.on('sync', function(data){
            console.log("sync", data)
            if(data.status == 'start'){
                $("#status_text").removeClass('text-success').removeClass('text-danger').removeClass('text-info').html(data.message)
                buttonSync.prop('disabled', true)
            }else if(data.status == 'progress'){
                $("#status_text").removeClass('text-success').removeClass('text-danger').addClass('text-info').html(data.message)
                buttonSync.prop('disabled', true)
            }else if(data.status == 'success'){
                $("#status_text").addClass('text-success').removeClass('text-danger').removeClass('text-info').html(data.message)
                buttonSync.prop('disabled', false)
            }
        })

        socket.on('connect_error', function (data) {
            console.log("TCL: error", data)
            buttonStartScan.prop('disabled', true)
            $("#status_text").removeClass('text-success').addClass('text-danger').html('Gagal Menghubungkan ke disposal')
        });

        socket.on('reconnecting', (number) => {
            buttonStartScan.prop('disabled', true)
            $("#status_text").removeClass('text-success').removeClass('text-danger').html('Mencoba menghubungkan ke disposal...')
        });

        socket.on('reconnect', (number) => {
            buttonStartScan.prop('disabled', false)
            $("#status_text").addClass('text-success').removeClass('text-danger').html('Berhasil terhubung ke disposal')
        });

    }
    
    function handlePageSelectDisposal() {
        $('#btn__select_disposal').click(function(){
            var disposalID = $('#input__disposal').val()
            window.location.replace('/haul-monitor/'+disposalID)
        })
    }

    function handlePageSetup() {
        $('#table__list-units').DataTable({
            pagination: false
        });
    }

    $(document).ready(function(){
        var pages = {
            '#page__select-disposal': handlePageSelectDisposal,
            '#page__setup': handlePageSetup
        }

        Object.keys(pages).forEach(function(index){
            if($(index).length){
                pages[index]()
            }

        })
    })
}(jQuery))