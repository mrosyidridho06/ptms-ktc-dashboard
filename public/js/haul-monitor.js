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
    
    function init(){
        var buttonStartScan = $('#start_scan');
        var buttonStopScan = $('#stop_scan');
        var buttonSync = $('#sync_button');

        var datatable = $('#haulMonitor').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/haul-monitor/_index',
            order: [[4, 'desc']],
            columns: [
                // { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'tag' },
                { data: 'unit_name', name: 'unit_name' },
                { data: 'disposal_name' },
                { data: 'front_loading', name: 'front_loading' },
                { data: 'date_in_disposal', name: 'date_in_disposal' },
            ]
        })
        console.log("TCL: init -> datatable", datatable)
        
        buttonStartScan.on('click', startMonitoring)
        buttonStopScan.on('click', stopMonitoring)
        

        socket.on('connect', function(){
            console.log('connected')
            $("#status_text").addClass('text-success').removeClass('text-danger').html('Berhasil terhubung ke disposal')
            socket.emit('monitor', 'check')
        })

        socket.on('scanned', function(response){
            console.log("TCL: init -> response", response)
            if(response.sync_status){
                buttonSync.show()
            }else{
                buttonSync.hide()
            }

            if(buttonStartScan.is(':visible') && response.status){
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

        socket.on('monitor', function(data){
            if(data.status){
                $('#status_text').removeClass('text-danger').addClass('text-success').html('Monitoring...')
                buttonStartScan.hide()
                buttonStopScan.show()
            }else {
                buttonStartScan.show()
                buttonStartScan.find('i').addClass('fa-play').removeClass('fa-spinner').removeClass('fa-spin')
                $('#status_text').removeClass('text-success').addClass('text-danger').html('Berhenti')
                buttonStopScan.hide()
            }

            if(data.sync_status){
                buttonSync.show()
            }else{
                buttonSync.hide()
            }
        })

        socket.on('connect_error', function (data) {
            console.log("TCL: error", data)
            $("#status_text").removeClass('text-success').addClass('text-danger').html('Gagal Menghubungkan ke disposal')
        });

        socket.on('reconnecting', (number) => {
            $("#status_text").removeClass('text-success').removeClass('text-danger').html('Mencoba menghubungkan ke disposal...')
        });

        socket.on('reconnect', (number) => {
            $("#status_text").addClass('text-success').removeClass('text-danger').html('Berhasil terhubung ke disposal')
        });

    }
    
    $(document).ready(init)
}(jQuery))