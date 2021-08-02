jQuery(document).ready(function(){
    var btnAddUnit = $('#btn__add_houler')
    var selectUnitElement = $('#select__add_houler');
    var btnSave = $('#btn__save_setup')

    function clone(obj) {
        if (null == obj || "object" != typeof obj) return obj;
        var copy = obj.constructor();
        for (var attr in obj) {
            if (obj.hasOwnProperty(attr)) copy[attr] = obj[attr];
        }
        return copy;
    }

    function selectUnit(action, data){
        var el = $(selectUnitElement)
        switch (action) {
            case 'remove':
                el.find('[value='+data+']').remove()
                break;
            case 'add':
                var current = el.html()
                var options = `<option value="${data}">${data}</option>`
                el.html(current+options)
            default:
                break;
        }

        btnAddUnit.prop('disabled', el.html().trim() == '')
    }
    
    function addUnit(unit){
        window.dtTable.row.add(clone(unit)).draw()
        selectUnit('remove', unit.houler_id)
    }

    function getAttributeFromTable(index){
        var row = window.dtTable.row(index)
        var element = $(row.node())
        var attr = row.data() == undefined ? {} : row.data()
        var newattr = {
            driver_id: element.find('select[name=driver_id]').val(),
            hourmeter_awal: element.find('input[name=hourmeter_awal]').val(),
            hourmeter_akhir: element.find('input[name=hourmeter_akhir]').val(),
            kilometer_awal: element.find('input[name=kilometer_awal]').val(),
            kilometer_akhir: element.find('input[name=kilometer_akhir]').val(),
            loader_id: element.find('select[name=loader_id]').val(),
            operator_id: element.find('select[name=operator_id]').val(),
            front_loading_id: element.find('select[name=front_loading_id]').val(),
        }
        
        Object.keys(newattr).map(function(key){
            if(newattr[key] !== undefined && newattr[key] !== '' && newattr[key] !== null){
                attr[key] = newattr[key]
            }
        })
        
        return attr
    }

    function submitSetup(){
        var units = [];

        window.dtTable.rows().toArray()[0].map(function(index){
            var data = getAttributeFromTable(index)
            units.push(data)
        })

        var attributes = {
            disposal_id: $('#selected_disposal').val(),
            shift: $('#selected_shift').val(),
            supervisor_id: $('#selected_supervisor').val(),
            foreman_id: $('#selected_foreman').val(),
            units: units
        }

        $.ajax({
            url: window.location.pathname,
            method: 'POST',
            data: attributes,
            success: function(response){
                swal('Berhasil', 'Berhasil disetup', 'success')
                setTimeout(function(){
                    window.location.reload()
                }, 500)
            },
            error: function(response){
                swal('Gagal', response.responseJSON.message, 'error')
                // console.log("TCL: submitSetup -> response", )
                
            }
        })

    }

    function saveSetup(){
        var units = [];

        window.dtTable.rows().toArray()[0].map(function(index){
            var data = getAttributeFromTable(index)
            units.push(data)
        })

        var attributes = {
            disposal_id: $('#selected_disposal').val(),
            shift: $('#selected_shift').val(),
            supervisor_id: $('#selected_supervisor').val(),
            foreman_id: $('#selected_foreman').val(),
            units: units
        }

        $.ajax({
            url: window.location.pathname + '/setup/' + $('input[name=setup_id]').val(),
            method: 'PATCH',
            data: attributes,
            success: function(response){
                swal('Berhasil', 'Berhasil disetup', 'success')
                setTimeout(function(){
                    window.location.reload()
                }, 500)
            },
            error: function(response){
                swal('Gagal', response.responseJSON.message, 'error')
                // console.log("TCL: submitSetup -> response", )
                
            }
        })

    }

    
    var renderInputNumber = (name, value) => {
        return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${value ? value : 0}"/>`
    }
    
    var renderDriver = (value, a, data, config) => {
        var options = '';
        JSON.parse(localStorage.getItem('driver')).map(function(data){
            var selected = value == data.id ? 'selected' : ''
            options += `<option value="${data.id}" ${selected}>${data.name}</option>`
        })
        return `<select name="driver_id" class="form-control">${options}</select>`
    }
    
    var renderLoader = (value, a, data, config) => {
        var options = '';
        JSON.parse(localStorage.getItem('loaders')).map(function(data){
            var selected = value == data.id_exc ? 'selected' : ''
            options += `<option value="${data.id_exc}" ${selected}>${data.id_exc}</option>`
        })
        return `<select name="loader_id" class="form-control">${options}</select>`
    }

    var renderOperator = (value, a, data, config) => {
        var options = '';
        var current = getAttributeFromTable(config.row)
        var previous = getAttributeFromTable(config.row-1)

        JSON.parse(localStorage.getItem('operator')).map(function(data){
            var selected = (current.loader_id == previous.loader_id) && (data.id == previous.operator_id) || (value == data.id)
            options += `<option value="${data.id}" ${selected ? 'selected' : ''}>${data.name}</option>`
        })
        return `<select name="operator_id" class="form-control">${options}</select>`
    }
    
    var renderFrontLoading = (value, a, data, config) => {
        var options = '<option value="">Pilih</option>';
        JSON.parse(localStorage.getItem('front_loadings')).map(function(data){
            var selected = value == data.id ? 'selected' : ''
            options += `<option value="${data.id}" ${selected}>PIT ${data.pit} Blok ${data.blok}</option>`
        })
        return `<select name="front_loading_id" class="form-control">${options}</select>`
    }
    
    var renderAction = (value, a, data, config) => {
        var setupID = $('input[name=setup_id]').val()
        return `
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Pilih Aksi
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item text-primary" target="_blank" href="${window.location.pathname + '/setup/' + setupID + '/problem?houler='+data.houler_id}"><i class="fa fa-plus"></i> Tambah Problem</a>
                <a class="dropdown-item text-danger" data-toggle="delete" data-index="${config.row}"><i class="fa fa-times"></i> Hapus</a>
            </div>
        </div>
        `
    }
    
    window.dtTable = $('#table__list-setups').DataTable({
        paging: false,
        columns: [
            { data: 'no', render: (a,b,c,config) => config.row + 1 },
            { data: 'driver_id', render: renderDriver },
            { data: 'houler_id' },
            { data: 'hourmeter_awal', render: (value) => renderInputNumber('hourmeter_awal', value) },
            { data: 'hourmeter_akhir', render: (value) => renderInputNumber('hourmeter_akhir', value)},
            { data: 'kilometer_awal', render: (value) => renderInputNumber('kilometer_awal', value)},
            { data: 'kilometer_akhir', render: (value) => renderInputNumber('kilometer_akhir', value)},
            { data: 'loader_id', render: renderLoader},   
            { data: 'operator_id', render: renderOperator},   
            { data: 'front_loading_id', render: renderFrontLoading},
            { data: 'action', render: renderAction},   
        ]
    })

    window.dtTable.on('draw.dt', function(){
        var btnDeleteUnit = $('button[data-toggle=delete]')
        btnDeleteUnit.off().click(function(){
            var index = $(this).data('index')
            var row = dtTable.row(index)
            var data = row.data() == undefined ? {} : row.data()

            selectUnit('add', data.houler_id )
            dtTable.row(index).remove()
            dtTable.rows().invalidate().draw()

        })
    })

    var setupID = $('input[name=setup_id]').val()
    $.get(window.location.pathname+'/setup/'+setupID, function(data){
        if(data.units !== undefined){
            data.units.forEach(function(unit){
                addUnit(unit)
            })
        }
    })
    btnAddUnit.click(function(){
        addUnit({houler_id: $(selectUnitElement).val()})
    })
    btnSave.click(saveSetup)
})