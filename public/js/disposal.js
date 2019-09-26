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
        console.info('%c ima here')
        console.log(form)
        form.attr('action', form.attr('action')+'/'+$(this).data('id'))
    }
    
    function init(){
        // $('#do_connect').on('click', checkConnection)

        if($('#table__disposals').length){

            var buttonAction = function(a,b,data){
                return `

                <div class="dropdown">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Pilih Aksi
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="/disposal/${data.id}"><i class="fa fa-eye"></i> Detail</a>
                        <a class="dropdown-item" href="/disposal/${data.id}/edit"><i class="fa fa-pencil"></i> Edit</a>
                        <a class="dropdown-item ${data.is_deleteable ? 'delete_disposal' : 'disabled'}" href="#" ${data.is_deleteable ? 'data-toggle="modal" data-target="#modal_delete" data-id="'+data.id+'"' : ''}><i class="fa fa-trash"></i> Hapus</a>
                        <a class="dropdown-item" href="/area/create?disposal=${data.id}"><i class="fa fa-bandcamp"></i> Tambahkan ke area</a>
                    </div>
                </div>
                `
            }
            
            $('#table__disposals').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/disposal',
                order: [[4, 'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                    { data: 'name', name: 'name' },
                    { data: 'host', name: 'host', searchable: false},
                    { data: 'status', name: 'status', searchable: false},
                    { data: 'action', orderable: false, render: buttonAction, searchable: false  },
                ]
            }).on('draw.dt', function(){
                $('#table__disposals').find('.delete_disposal').on('click', deleteDisposal);
            })
        }
    }
    
    $(document).ready(init)
}(jQuery))