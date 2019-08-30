(function($){
    function _handleCreatePage(){
        var default_scan_status = $('#scan_status').val();
        var host = getDisposal().host
        console.log("TCL: function_handleCreatePage -> getDisposal()", getDisposal())
        window.socket = io.connect(host+'/tags')
        var alertComponent = $('#alert__component')
        var scan_status = $('#scan_status');
        var scan_result = $('#scan_result')
        var scan_btn = $("button#get_tag")
        var create_btn = $("#button_add_unit")
    
        socket.on('connecting', function(){
            console.log('connecting........')
        })
        
        socket.on('connect', function(s){
            socket.emit('monitor', 'check')
            console.log("TCL: scan_status", scan_status)
            scan_status.html('<span class="text-success">Terhubung</span>')
            
            $('button#get_tag').prop('disabled', false)
        })
        
        socket.on('monitor', function(response){
            if(response.data.status){
                alertComponent.show()
                alertComponent.addClass('alert-danger').removeClass('alert-success').html("Monitor sedang aktif, silahkan nonaktifkan terlebih dahulu")
                scan_btn.prop('disabled', true)
                create_btn.prop('disabled', true)
                return;
            }
            alertComponent.hide()
            alertComponent.html("")
            scan_btn.prop('disabled', false)
            create_btn.prop('disabled', false)
        })
        
        var getIDofTag = function(){
            console.log('asdasdasdas');
            var button = $('button#get_tag')
            // disable button and change icon to loading
            button.prop('disabled', true);
            button.find('i').removeClass('fa-qrcode').addClass('fa-spinner').addClass('fa-spin')
    
            //try connect to websocket
            scan_status.html('menyambungkan..')
            scan_result.val('')
            socket.on('register', function(response){
                if(response.status == 'error'){
                    scan_status.html('<span class="text-danger">'+response.message+'</span>')
                    $('button#get_tag').find('i').addClass('fa-qrcode').removeClass('fa-spinner').removeClass('fa-spin')
                    $('button#get_tag').prop('disabled', false)
                    swal('Error', response.message, 'error')
                }else if(response.status == 'process'){
                    scan_status.html(response.message)
                } else if(response.status == 'done') {
                    scan_result.val(response.data.tag)
                    scan_status.html('<span class="text-success">'+response.message+'</span>')
                    $('button#get_tag').find('i').addClass('fa-qrcode').removeClass('fa-spinner').removeClass('fa-spin')
                    $('button#get_tag').prop('disabled', false)
        
                    if(response.data.id !== undefined){
                        $('input[name=code]').val(response.data.code)
                        $('input[name=name]').val(response.data.name)
                        $('input[name=type]').val(response.data.type)
                        $('input[name=loaded]').val(response.data.loaded)
                        $('input[name=supir_Pagi]').val(response.data.morning_driver)
                        $('input[name=supir_Malam]').val(response.data.night_driver)
                        $('#button_add_unit').prop('disabled', true)
                        $('.input_scan').prop('disabled', true)
                    }else {
                        $('#button_add_unit').prop('disabled', false)
                        $('.input_scan').val('').prop('disabled', false)
                    }
                }
                    
            })
    
            socket.emit('register')
        }
        
        socket.on('disconnect', function(){
            scan_status.html('<span class="text-danger">Gagal Terhubung, Silahkan coba lagi</span>')
            $('button#get_tag').prop('disabled', false)
            $('button#get_tag').find('i').addClass('fa-qrcode').removeClass('fa-spinner').removeClass('fa-spin')
        })

        $("button#get_tag").on('click', getIDofTag)
    }
    
    var deleteUnit = function(){
        console.log("TCL: deleteUnit -> form", form)
        var form = $('#delete-form')
        form.attr('action', form.attr('action')+'/'+$(this).data('id'))
    }
    
    function _handleIndexPage(){
        buttonAction = function(a,b,data){
            return `<div class="dropdown">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Pilih Aksi
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="/unit/${data.id}"><i class="fa fa-eye"></i> Detail</a>
                        <a class="dropdown-item" href="/unit/${data.id}/edit"><i class="fa fa-pencil"></i> Edit</a>
                        <a class="dropdown-item text-danger" href="/unit/${data.id}"><i class="fa fa-trash"></i> Hapus</a>
                    </div>
                </div>`
        }

        $('#table__units').find('.delete_unit').on('click', deleteUnit);
        var datatable = $('#table__units').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/unit',
            order: [[4, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'tag', name: 'tag' },
                { data: 'code', name: 'code' },
                { data: 'name', name: 'name' },
                { data: 'type', name: 'type' },
                { data: 'driver_name', name: 'driver_name', orderable: false  },
                { data: 'action', render: buttonAction, orderable: false}
                // { data: 'action', },
            ]
        })
    }
    
    var getDisposal = function(){
        return $('#selectArea').find(':selected').data('disposal')
    }
    
    function init(){
        if($('#create__unit').length){
            _handleCreatePage()
        }

        if($('#table__units').length){
            _handleIndexPage()
        }

        if($('#get_tag').length){
            // initiateConnection();
        }
        
        $('#selectArea').on('change', function(){
            var data = $(this).find(':selected').data('content')
            console.log("TCL: init -> data", data)
            var selected = $('#areaSelected');
            selected.find('#area_name').html(data.name)
            selected.find('#area_disposal').html(getDisposal().name)
            selected.find('#area_loading_point').html(data.front_loading)
            selected.find('#area_distance').html(data.distance)
            // window.socket.disconnect();

            // window.socket = io.connect(getDisposal().host+'/tags', {forceNew: true})
            // socket.connect()
            console.log("TCL: init -> host", getDisposal())
            console.log("TCL: init -> window.socket", window.socket)
            console.log("TCL: init -> socket", socket)

            // console.log('asdasdasd', socket)
            // _handleCreatePage()
            // initiateConnection();
        })
    }
    
    $(document).ready(init);
})(jQuery)