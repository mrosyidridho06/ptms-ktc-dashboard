(function($){
    var form = $('#create_disposal')
    var buttons = {
        connect: $('#do_connect'),
        submit: form.find('#add_disposal')
    }
    
    // check connection in configuration
    function getFillable(){
        return {
            name: form.find('[name=name]').val(),
            ip_address: $('#configuration_ip_address').val(),
            port: $('#configuration_port').val()
        }
    }

    function checkConnection(event){
        var status_el = $('#connection_status')
        var config = getFillable()
        // status text
        var CONNECTING = "Menyambungkan..."
        var CONNECTED = "<span class='text-success'>Tersambung</span>"
        var ERROR = "<span class='text-danger'>Gagal Tersambung {error}</span>"

        var html = `
        <dl class="row">
            <dt class="col-sm-3">REST API</dt>
            <dd class="col-sm-9" id="rest_api_status">${CONNECTING}</dd>
            <dt class="col-sm-3">WEBSOCKET</dt>
            <dd class="col-sm-9" id="websocket_status">${CONNECTING}</dd>
            <dt class="col-sm-3">CONNECT TO SCANNER</dt>
            <dd class="col-sm-9" id="scanner_status">${CONNECTING}</dd>
        </dl>
        `
        status_el.html(html)
        
        //check rest api
        // $.ajax({url: config.ip_address+':'+config.port}).done(changeStatusRest).fail(function(d,e,f){

        // })
    }
    
    var deleteDisposal = function(){
        var form = $('#delete-form')
        form.attr('action', form.attr('action')+'/'+$(this).data('id'))
    }
    
    function init(){
        // $('#do_connect').on('click', checkConnection)

        if($('#table__disposals').length){
            $('#table__disposals').find('.delete_disposal').on('click', deleteDisposal);
        }
    }
    
    $(document).ready(init)
}(jQuery))