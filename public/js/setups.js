(function($){
    var selectUnitElement = $('#select__add_houler');
    var btnAddUnit = $('#btn__add_houler')
    var btnSave = $('#btn__save_setup')


    function clone(obj) {
        if (null == obj || "object" != typeof obj) return obj;
        var copy = obj.constructor();
        for (var attr in obj) {
            if (obj.hasOwnProperty(attr)) copy[attr] = obj[attr];
        }
        return copy;
    }
    
    function isPage(name){
        switch (name) {
            case 'create':
                return $("#page__setup").length        
            default:
                return false;
        }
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

    function addUnit(unit, isRemove = true){
        window.dtTableSetup.row.add(unit).draw()
        if(isRemove){
            selectUnit('remove', unit.houler_id)
        }
    }

    function getAttributeFromTable(index){
        var row = window.dtTableSetup.row(index)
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
        var btn = $(this)

        window.dtTableSetup.rows().toArray()[0].map(function(index){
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

        btn.prop('disabled', true).find('i').removeClass('fa-check').addClass('fa-spin fa-spinner')
        
        $.ajax({
            url: window.location.pathname,
            method: 'POST',
            data: attributes,
            success: function(response){
                btn.prop('disabled', false).find('i').addClass('fa-check').removeClass('fa-spin fa-spinner')
                swal('Berhasil', 'Berhasil disetup', 'success')
                setTimeout(function(){
                    window.location.reload()
                }, 500)
            },
            error: function(response){
                btn.prop('disabled', false).find('i').addClass('fa-check').removeClass('fa-spin fa-spinner')
                swal('Gagal', response.responseJSON.message, 'error')
                // console.log("TCL: submitSetup -> response", )
                
            }
        })

    }

    function saveSetup(){
        var units = [];

        window.dtTableSetup.rows().toArray()[0].map(function(index){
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
            url: '/haul-monitor/' + $('input[name=disposal_id]').val()  + '/setup/' + $('input[name=setup_id]').val(),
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

    var renderInputNumber = (name, value, data={}, page) => {
        if((name == 'hourmeter_akhir' || name == 'kilometer_akhir') && page == 'detail'){
            return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="0"/>`
        }

        if((name == 'hourmeter_awal' || name == 'kilometer_awal') && page == 'create' && data.houler){
            return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.houler[name.replace('_awal', '')]}"/>`
        }
        
        return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${value ? value : 0}"  ${data.status === 0 ? 'disabled' : ''}/>`
    }

    var renderDriver = (value, a, data, config, page) => {
        var options = '';
        JSON.parse(localStorage.getItem('driver')).map(function(data){
            var selected = value == data.id ? 'selected' : ''
            options += `<option value="${data.id}" ${selected}>${data.name}</option>`
        })
        return `<select name="driver_id" class="form-control" ${data.status === 0 && !isPage('create') ? 'disabled' : ''}>${options}</select>`
    }

    var renderLoader = (value, a, data, config) => {
        var options = '';
        JSON.parse(localStorage.getItem('loaders')).map(function(data){
            var selected = value == data.id_exc ? 'selected' : ''
            options += `<option value="${data.id_exc}" ${selected}>${data.id_exc}</option>`
        })
        return `<select name="loader_id" class="form-control" ${data.status === 0 && !isPage('create') ? 'disabled' : ''}>${options}</select>`
    }

    var renderOperator = (value, a, data, config) => {
        var options = '';
        var current = getAttributeFromTable(config.row)
        var previous = getAttributeFromTable(config.row-1)

        JSON.parse(localStorage.getItem('operator')).map(function(data){
            var selected = (current.loader_id == previous.loader_id) && (data.operator_id == previous.operator_id) || (value == data.id)
            options += `<option value="${data.id}" ${selected ? 'selected' : ''}>${data.name}</option>`
        })
        return `<select name="operator_id" class="form-control" ${data.status === 0  && !isPage('create') ? 'disabled' : ''}>${options}</select>`
    }
    
    var renderFrontLoading = (value, a, data, config) => {
        var options = '';
        JSON.parse(localStorage.getItem('front_loadings')).map(function(data){
            var selected = value == data.front_loading_id ? 'selected' : ''
            options += `<option value="${data.id}" ${selected}>PIT ${data.pit} Blok ${data.blok}</option>`
        })
        return `<select name="front_loading_id" class="form-control" ${data.status === 0 && !isPage('create') ? 'disabled' : ''}>${options}</select>`
    }

    var renderAction = (value, a, data, config) => {
        return `
            <button class="btn btn-danger btn-sm" data-toggle="delete" data-index="${config.row}"><i class="fa fa-times"></i></button>
        `
    }


    var renderActionDetail = (value, a, data, config) => {
        return `
            <button class="btn btn-primary btn-sm" data-index="${config.row}"><i class="fa fa-eye"></i> Lihat Detail</button>
        `
    }

    var renderActionMonitorPage = (value, a, data, config) => {
        var setupID = $('input[name=setup_id]').val()
                // <a class="dropdown-item text-danger" data-toggle="delete" data-index="${config.row}"><i class="fa fa-times"></i> Hapus</a>
        return `
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  ${data.status === 0 ? 'disabled' : ''}>
                Pilih Aksi
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item text-primary" target="_blank" href="${window.location.pathname + '/setup/' + setupID + '/problem?houler='+data.houler_id}"><i class="fa fa-plus"></i> Tambah Problem</a>
            </div>
        </div>
        `
    }

    function createPage(){
        var btnSubmit = $('#btn__submit_setup')
        var btnReset = $('#btn__reset_unit')

        function deleteUnitFromList(){
            var index = $(this).data('index')
            console.log("TCL: index", index)
            var row = dtTableSetup.row(index)
            var data = row.data() == undefined ? {} : row.data()

            selectUnit('add', data.houler_id )
            dtTableSetup.row(index).remove()
            console.log("TCL: deleteUnitFromList -> dtTableSetup", dtTableSetup.data())
            dtTableSetup.rows().invalidate().draw()
        }

        function handleChangeOperator(){
            var loaderID = $(this).closest('tr').find('select[name=loader_id]').val()
            var operatorID = $(this).val()
            var currentIndex = $(this).closest('tr')
            var fieldOtherLoader = $('#table__list-setups').find('select[name=loader_id]').filter(function(loader){return this.value == loaderID})
            var data = dtTableSetup.row(currentIndex).data()

            data.operator_id = operatorID
            
            fieldOtherLoader.map(function(index, loader){
                $(loader).closest('tr').find('select[name=operator_id]').val(operatorID)
            })
        }

        function handleChangeLoader(){
            var loaderID = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            var data = dtTableSetup.row(currentIndex).data()
            var fieldOtherLoader = $('#table__list-setups').find('select[name=loader_id]').filter(function(index){
                return this.value == loaderID && currentIndex !== index
            }) 

            data.loader_id = loaderID
            
            if(fieldOtherLoader.length){
                operatorID = fieldOtherLoader.closest('tr').find('select[name=operator_id]').val()
                frontLoadingID = fieldOtherLoader.closest('tr').find('select[name=front_loading_id]').val()
                $(this).closest('tr').find('select[name=operator_id]').val(operatorID)
                $(this).closest('tr').find('select[name=front_loading_id]').val(frontLoadingID)
            }
        }
        
        function handleChangeDriver(){
            var driverID = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            var data = dtTableSetup.row(currentIndex).data()
            data.driver_id = driverID
        }
        
        function handleChangeFrontLoading(){
            var frontLoadingID = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            var data = dtTableSetup.row(currentIndex).data()
            data.front_loading_id = frontLoadingID
        }
        
        function resetUnitSelected(){
            dtTableSetup.data().toArray().map(function(data){
                selectUnit('add', data.houler_id)
            })
            dtTableSetup.clear().draw()
        }
        
        window.dtTableSetup = $('#table__list-setups').DataTable({
            paging: false,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_id', render: renderDriver },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', render: (value,a,data) => renderInputNumber('hourmeter_awal', value, {}, 'create') },
                { data: 'hourmeter_akhir', render: (value) => renderInputNumber('hourmeter_akhir', value)},
                { data: 'kilometer_awal', render: (value,a,data) => renderInputNumber('kilometer_awal', value, {}, 'create')},
                { data: 'kilometer_akhir', render: (value) => renderInputNumber('kilometer_akhir', value)},
                { data: 'loader_id', render: renderLoader},   
                { data: 'operator_id', render: renderOperator},   
                { data: 'front_loading', render: renderFrontLoading},
                { data: 'action', render: renderAction},   
            ]
        })
    
        window.dtTableSetup.on('draw.dt', function(){
            var btnDeleteUnit = $('button[data-toggle=delete]')
            var selectOperator = $('select[name=operator_id]')
            var selectLoader = $('select[name=loader_id]')
            var selectDriver = $('select[name=driver_id]')
            var selectFrontLoading = $('select[name=front_loading_id]')

            btnDeleteUnit.off().click(deleteUnitFromList)
            selectOperator.off().on('change', handleChangeOperator)
            selectLoader.off().on('change', handleChangeLoader)
            selectDriver.off().on('change', handleChangeDriver)
            selectFrontLoading.off().on('change', handleChangeFrontLoading)
            
            var total = dtTableSetup.page.info().recordsTotal
            var selectedUnitElement = $('#unit__selected')
            var totalUnitElement = $('#total__unit_selected')
            selectedUnitElement.hide();

            if(total){
                selectedUnitElement.show();
                totalUnitElement.html(total)
            }
        })
    
        $.get(window.location.pathname+'/latest', function(data){
            if(data.units !== undefined){
                data.units.map(function(unit){
                    addUnit(unit)
                })
            }
        })
        
        
        $.get('/api/persons?position=driver', function(data){
            window.localStorage.setItem('driver', JSON.stringify(data))
        })
    
        $.get('/api/persons?position=operator', function(data){
            window.localStorage.setItem('operator', JSON.stringify(data))
        })
    
        $.get('/api/unit-loaders', function(data){
            window.localStorage.setItem('loaders', JSON.stringify(data))
        })
    
        $.get('/api/front-loadings?disposal_id='+$('#selected_disposal').val(), function(data){
            window.localStorage.setItem('front_loadings', JSON.stringify(data))
        })
    
        btnAddUnit.click(function(){
            addUnit({houler_id: $(selectUnitElement).val()})
        })

        btnSubmit.click(submitSetup)
        btnReset.click(resetUnitSelected)
    }
    
    function detailPage(){
        var renderKilometerAkhir = function(value, a, data, config){
            return (!value) ? renderInputNumber('kilometer_akhir') : value
        }

        var renderHourmeterAkhir = function(value, a, data, config){
            return (!value) ? renderInputNumber('hourmeter_akhir') : value
        }
        
        window.dtTableSetup = $('#table__list-setups').DataTable({
            paging: false,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_name' },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', name: 'hourmeter_awal'},
                { data: 'hourmeter_akhir', render: renderHourmeterAkhir},
                { data: 'kilometer_awal' },
                { data: 'kilometer_akhir', render: renderKilometerAkhir},
                { data: 'loader_id'},   
                { data: 'operator_name'},   
                { data: 'front_loading_detail',},
                { data: 'total_ritasi',},
                { data: 'action', render: renderActionDetail},   
            ]
        })

        $.get(window.location.pathname, function(data){
            if(data.units !== undefined){
                data.units.map(function(unit){
                    addUnit(unit, false)
                })
            }
        })
        btnSave.click(saveSetup)
    }

    function monitorPage(){
        window.dtTableSetup = $('#table__list-setups').DataTable({
            paging: false,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_id', render: renderDriver },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', render: (value,a,data) => renderInputNumber('hourmeter_awal', value, data) },
                { data: 'hourmeter_akhir', render: (value,a,data) => renderInputNumber('hourmeter_akhir', value, data)},
                { data: 'kilometer_awal', render: (value,a,data) => renderInputNumber('kilometer_awal', value, data)},
                { data: 'kilometer_akhir', render: (value,a,data) => renderInputNumber('kilometer_akhir', value, data)},
                { data: 'loader_id', render: renderLoader},   
                { data: 'operator_id', render: renderOperator},   
                { data: 'front_loading_id', render: renderFrontLoading},
                { data: 'action', render: renderActionMonitorPage},   
            ]
        })

        window.dtTableSetup.on('draw.dt', function(){
            var btnDeleteUnit = $('button[data-toggle=delete]')
            btnDeleteUnit.off().click(function(){
                var index = $(this).data('index')
                var row = dtTableSetup.row(index)
                var data = row.data() == undefined ? {} : row.data()
    
                selectUnit('add', data.houler_id )
                dtTableSetup.row(index).remove()
                dtTableSetup.rows().invalidate().draw()
    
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


        $('#sync_setup').click(function(){
            var setupID = $(this).data('id')
            var btn = $(this)
            btn.prop('disabled', true).find('i').removeClass('fa-refresh').addClass('fa-spin fa-spinner')
            $.ajax({
                method: 'POST',
                url: window.location.pathname + '/setup',
                data: {sync: true, setup_id: setupID},
                success: function(response){
                    swal('Berhasil', response.message, 'success')
                    setTimeout(() => {
                        window.location.reload()
                    }, 500);
                    btn.prop('disabled', false).find('i').addClass('fa-refresh').removeClass('fa-spin fa-spinner')
                },
                error: function(response){
                    console.log("TCL: response", response)
                    swal('Gagal', response.responseJSON.message, 'error')
                    btn.prop('disabled', false).find('i').addClass('fa-refresh').removeClass('fa-spin fa-spinner')
                }
            })
        })
    }
    
    $(document).ready(function(){
        var pages = {
            '#page__setup': createPage,
            '#page__setup-detail': detailPage,
            '#modal__check-setup': monitorPage
        }

        $('#select__add_houler').select2({
            width: '100%'
        })
        Object.keys(pages).map(function(pageID){
            if($(pageID).length){
                pages[pageID]()
            }
        })
    })

})(jQuery)