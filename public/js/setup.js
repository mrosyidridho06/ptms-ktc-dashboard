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
            case 'detail':
                return $('#page__setup_detail').length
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
            loader_hourmeter_awal: element.find('input[name=loader_hourmeter_awal]').val(),
            loader_hourmeter_akhir: element.find('input[name=loader_hourmeter_akhir]').val(),
            operator_id: element.find('select[name=operator_id]').val(),
            operator_name: element.find('select[name=operator_id]').find(':selected').text(),
            front_loading_id: element.find('select[name=front_loading_id]').val(),
        }
        
        Object.keys(newattr).map(function(key){
            if(newattr[key] !== undefined && newattr[key] !== '' && newattr[key] !== null){
                attr[key] = newattr[key]
            }
        })
        
        return attr
    }

    function submitSetup(check){
        var units = [];
        var btn = $('#btn__submit_setup')

        window.dtTableSetup.rows().toArray()[0].map(function(index){
            var data = getAttributeFromTable(index)
            units.push(data)
        })

        var attributes = {
            disposal_id: $('#selected_disposal').val(),
            shift: $('#selected_shift').val(),
            supervisor_id: $('#selected_supervisor').val(),
            foreman_id: $('#selected_foreman').val(),
            units: units,
            check: check
        }

        btn.prop('disabled', true).find('i').removeClass('fa-check').addClass('fa-spin fa-spinner')
        
        $.ajax({
            url: window.location.pathname,
            method: 'POST',
            data: attributes,
            success: function(response){
                btn.prop('disabled', false).find('i').addClass('fa-check').removeClass('fa-spin fa-spinner')
                if(response.check){
                    swal('Perhatian', response.message, 'info')
                    swal({
                        title: "Peringatan!",
                        text: response.message,
                        type: "warning",
                        icon: "warning",
                        buttons: ["Batalkan", "Ya, Lanjutkan"]
                      }).then((willContinue) => {
                        if (willContinue) {
                            submitSetup(false)
                        }
                      });;
                    return;
                }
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
        btn.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner')
        $.ajax({
            url: '/haul-monitor/' + $('input[name=disposal_id]').val()  + '/setup/' + $('input[name=setup_id]').val(),
            method: 'PATCH',
            data: attributes,
            success: function(response){
                btn.prop('disabled', true).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                swal('Berhasil', 'Berhasil disetup', 'success')
                setTimeout(function(){
                    window.location.reload()
                }, 500)
            },
            error: function(response){
                btn.prop('disabled', false).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
                swal('Gagal', response.responseJSON.message, 'error')
                // console.log("TCL: submitSetup -> response", )
                
            }
        })

    }

    var renderInputNumber = (name, value, data={}, config={}, page='') => {
        // if((name == 'hourmeter_akhir' || name == 'kilometer_akhir') && page == 'detail'){
        //     return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="0"/>`
        // }

        // if((name == 'hourmeter_awal' || name == 'kilometer_awal') && page == 'create' && data.houler){
        //     return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.houler[name.replace('_awal', '')]}"/>`
        // }
        if (page != 'create' || page != '') {
            // console.log(data)
            var isDisabledInput = data.status === 0 ? 'disabled' : ''
        }
        if (page == 'detail') {
            var created = new Date(data.created_at).getTime()
            var now = new Date().getTime()
            var timeDiff = (now - created) / 3600000 //ms to hour
            // console.log(timeDiff)
            isDisabledInput = 24 < timeDiff ? 'disabled' : ''
        }

        if ((name == 'hourmeter_awal' || name == 'hourmeter_akhir')) {
            var disabledInputNumberHourmeter = () => {
                if  (data.hourmeter_awal == null || data.hourmeter_akhir == null) return

                if ((page != 'create' || page != '') && (page == 'detail' || page == 'monitor')) {
                    return data.hourmeter_awal != 0 ? 'disabled' : isDisabledInput
                }
                return data.hourmeter_akhir != 0 ? 'disabled' : ''
            }
 
            if (name == 'hourmeter_awal' && page == 'create') {
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.hourmeter_akhir ? data.hourmeter_akhir : 0}" ${disabledInputNumberHourmeter()}/>`
            }
            if (name == 'hourmeter_akhir' && page == 'create') {
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="0"/>`
            }
            if(page != 'create' || page != '') {
                return name == 'hourmeter_awal' ? `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.hourmeter_awal ? data.hourmeter_awal : 0}" ${disabledInputNumberHourmeter()}/>` : `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.hourmeter_akhir ? data.hourmeter_akhir : 0}" ${isDisabledInput}/>`
            }
        }

        if((name == 'loader_hourmeter_awal' || name == 'loader_hourmeter_akhir')){
            var disabledInputNumberHourmeter = () => {
                if  (data.loader_hourmeter_awal == null || data.loader_hourmeter_akhir == null) return

                if ((page != 'create' || page != '') && (page == 'detail' || page == 'monitor')) {
                    return data.loader_hourmeter_awal != 0 ? 'disabled' : isDisabledInput
                }
                return data.loader_hourmeter_akhir != 0 ? 'disabled' : ''
            }
            var current = getAttributeFromTable(config.row)
            var previous = getAttributeFromTable(config.row-1)


            //page create
            if(name == 'loader_hourmeter_awal'  && page == 'create'){
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.loader_hourmeter_akhir ? data.loader_hourmeter_akhir : 0}" ${disabledInputNumberHourmeter()}/>`
            }

            // page detail and monitoring
            if(page != 'create' || page != '') {
                return name == 'loader_hourmeter_awal' ? `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.loader_hourmeter_awal ? data.loader_hourmeter_awal : 0}" ${disabledInputNumberHourmeter()}/>` : `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${data.loader_hourmeter_akhir ? data.loader_hourmeter_akhir : 0}" ${isDisabledInput}/>`
            }

            if(!current.loader_id){
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="0" />` //disabled
            }    
            if(current.loader_id == previous.loader_id){
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${name == 'loader_hourmeter_awal' ? previous.loader_hourmeter_awal : previous.loader_hourmeter_akhir}" ${isDisabledInput} />` //disabled
            } 
            if (name == 'loader_hourmeter_akhir' && page == 'create') {
                return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="0"/>`
            }
            // continue if current and prev are diff
        }
        return `<input style="max-width:80px" class="" type="number" name="${name}" id="" value="${value ? value : 0}"  ${isDisabledInput}/>`
    }

    var renderDriver = (value, a, data, config, page) => {
        var options = value ? `<option value="${data.driver_id}" selected>${data.driver_name}</option>` : '';
        data.driver_id = value
        return `<select style="100px" name="driver_id" class="form-control" ${data.status === 0 && !isPage('create') || isPage('detail') ? 'disabled' : ''}>${options}</select>`
    }

    var renderLoader = (value, a, data, config, page) => {
        var current = getAttributeFromTable(config.row)
        var previous = getAttributeFromTable(config.row-1)
        var options = ""
        if(!data.loader_id && previous.loader_id){
            data.loader_id = previous.loader_id
            data.loader = previous.loader
        }
        if(data.loader_id){
            options = `<option value="${data.loader_id}" selected>${data.loader_id}</option>`
        }
        return `<select style="100px" name="loader_id" class="form-control" ${data.status === 0 && !isPage('create') ? 'disabled' : ''}>${options}</select>`
    }

    var renderOperator = (value, a, data, config) => {
        var current = getAttributeFromTable(config.row)
        var previous = getAttributeFromTable(config.row-1)
        var options = ""
        var selected = (current.loader_id == previous.loader_id) && (data.operator_id == previous.operator_id)
        if(!data.operator_id && previous.operator_id){
            data.operator_id = previous.operator_id
            data.operator_name = previous.operator_name
        }   
        if(data.operator_id && data.operator_name){
            options = `<option value="${data.operator_id}" ${selected ? 'selected' : ''}>${data.operator_name}</option>`
        }
        return `<select name="operator_id" class="form-control" ${data.status === 0  && !isPage('create') || isPage('detail') ? 'disabled' : ''}>${options}</select>`
    }
    
    var renderFrontLoading = (value, a, data, config) => {
        var current = getAttributeFromTable(config.row)
        var previous = getAttributeFromTable(config.row-1)
        var options = ""
        if(!data.front_loading && previous.front_loading){
            data.front_loading_id = previous.front_loading_id
            data.front_loading = previous.front_loading
        }

        if(data.front_loading){
            options = `<option value="${data.front_loading_id}" selected>PIT ${data.front_loading.pit} Blok ${data.front_loading.blok}</option>`
        }
        return `<select name="front_loading_id" class="form-control" ${data.status === 0 && !isPage('create') || isPage('detail') ? 'disabled' : ''}>${options}</select>`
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

        return `
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  ${data.status === 0 ? 'disabled' : ''}>
                Pilih Aksi
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item text-primary" href="${window.location.pathname + '/setup/' + setupID + '/problem?houler='+data.houler_id}"><i class="fa fa-plus"></i> Tambah Problem</a>
            </div>
        </div>
        `
    }

    var select2Initialize = () => {
        var configs = {
            'driver_id': {
                url: '/api/persons',
                search: 'name',
                // width: '100%',
                allowClear: true,
                minimumInputLength: -1,
                placeholder:'Pilih Driver',
                // params: {
                //     position: 'driver'
                // },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: item.name
                    });
                }
            },
            'operator_id': {
                url: '/api/persons',
                search: 'name',
                // width: '100%',
                allowClear: true,
                placeholder:'Pilih Operator',
                // params: {
                //     position: 'operator'
                // },
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: item.name
                    });
                }
            },
            'loader_id': {
                url: '/api/unit-loaders',
                search: 'name',
                // width: '100%',
                allowClear: true,
                placeholder:'Pilih Exca',
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id_exc,
                        text: item.id_exc
                    });
                }
            },
            'front_loading_id': {
                url: '/api/front-loadings',
                // search: 'name',
                // width: '100%',
                params: {
                    disposal_id: $('#selected_disposal').val()
                },
                placeholder:'Pilih Front Loading',
                result: function (item) {
                    return Object.assign(item, {
                        id: item.id,
                        text: 'PIT' + item.pit + ' ' + 'BLOK' + ' ' + item.blok
                    });
                }
            }
        }

        Object.keys(configs).map(function(key){
            createSelect2('select[name='+key+']', configs[key])
        })
    }
    
    var changeValueSelect2 = function(el, data){
        if (el.find("option[value='" + data.id + "']").length) {
            el.val(data.id).trigger('change');
        } else { 
            // Create a DOM Option and pre-select by default
            var newOption = new Option(data.text, data.id, true, true);
            el.append(newOption);
        } 
    }
    
    var createSelect2 = function(el, config){
        var options = {
            minimumInputLength: -1,
            placeholder: config.placeholder,
            width: config.width ? config.width : '100px',
            ajax: {
                url: config.url,
                dataType: "json",
                type: "GET",
                data: function (params) {
                    var additionalParameter = config.params || {} 
                    return Object.assign(additionalParameter, {[config.search]: params.term || "", page: params.page || 1})
                },
                processResults: function (data) {
                    data.page = data.page || 1;
                    return {
                        results: data.data.map(config.result),
                        pagination: {
                            more: data.next_page_url ? true : false
                        }
                    }
                },
                cache: true,
                delay: 250
            }
        }

        $(el).select2(options)
    }

    function createPage(){
        var btnSubmit = $('#btn__submit_setup')
        var btnReset = $('#btn__reset_unit')

        function deleteUnitFromList(){
            var index = $(this).data('index')
            var row = dtTableSetup.row(index)
            var data = row.data() == undefined ? {} : row.data()

            selectUnit('add', data.houler_id )
            dtTableSetup.row(index).remove()
            dtTableSetup.rows().invalidate().draw()
        }

        function handleChangeOperator(){
            var loaderID = $(this).closest('tr').find('select[name=loader_id]').val()
            var operatorID = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            // var fieldOtherLoader = $('#table__list-setups').find('select[name=loader_id]').filter(function(index){
            //     return this.value == loaderID && currentIndex !== index
            // })
            var data = dtTableSetup.row(currentIndex).data()

            data.operator_id = operatorID
            
            // changeValueSelect2(fieldOtherLoader.closest('tr').find('select[name=operator_id]'), {id: operatorID, text: $(this).find(':selected').text()})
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
                operator = fieldOtherLoader.closest('tr').find('select[name=operator_id]')
                frontLoading = fieldOtherLoader.closest('tr').find('select[name=front_loading_id]')
                loaderHmAwal = fieldOtherLoader.closest('tr').find('input[name=loader_hourmeter_awal]')
                loaderHmAkhir = fieldOtherLoader.closest('tr').find('input[name=loader_hourmeter_akhir]')

                changeValueSelect2($(this).closest('tr').find('select[name=operator_id]'), {id: operator.val(), text: operator.first().find(':selected').text()})
                changeValueSelect2($(this).closest('tr').find('select[name=front_loading_id]'), {id: frontLoading.val(), text: frontLoading.first().find(':selected').text()})
                $(this).closest('tr').find('input[name=loader_hourmeter_awal]').val(loaderHmAwal.val()).trigger('change')
                $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').val(loaderHmAkhir.val()).trigger('change')
                // $(this).closest('tr').find('input[name=loader_hourmeter_awal]').prop('disabled', true)
                // $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').prop('disabled', true)
            } 
            // else {
            //     $(this).closest('tr').find('input[name=loader_hourmeter_awal]').prop('disabled', false)
            //     $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').prop('disabled', false)
            // }
        }
        
        function handleChangeLoaderHm(){
            var attrName = $(this).attr('name')
            var loaderID = $(this).closest('tr').find('select[name=loader_id]').val()
            var loaderHm = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            $('#table__list-setups').find('select[name=loader_id]').map(function(index){
                if (this.value == loaderID && currentIndex !== index) {
                    $(this).closest('tr').find('input[name='+attrName+']').val(loaderHm)
                }
            }) 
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
            scrollX: true,
            "scrollCollapse": true,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_id', render: renderDriver },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', render: (value,a,data,config) => renderInputNumber('hourmeter_awal', value, data, {}, 'create')},
                { data: 'hourmeter_akhir', render: (value,a,data,config) => renderInputNumber('hourmeter_akhir', value, {}, {}, 'create')},
                { data: 'kilometer_awal', render: (value) => renderInputNumber('kilometer_awal', value)},
                { data: 'kilometer_akhir', render: (value) => renderInputNumber('kilometer_akhir', value)},
                { data: 'loader_id', render: renderLoader},   
                { data: 'loader_hourmeter_awal', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_awal', value, data, config, 'create')},
                { data: 'loader_hourmeter_akhir', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_akhir', value, {}, config, 'create')},
                { data: 'operator_id', render: renderOperator},   
                { data: 'front_loading', render: renderFrontLoading},
                { data: 'action', render: renderAction},   
            ]
        })
    
        window.dtTableSetup.on('draw.dt', function(){
            var btnDeleteUnit = $('button[data-toggle=delete]')
            var selectOperator = $('select[name=operator_id]')
            var selectLoader = $('select[name=loader_id]')
            var inputLoaderHmAwal = $('input[name=loader_hourmeter_awal]')
            var inputLoaderHmAkhir = $('input[name=loader_hourmeter_akhir]')
            var selectDriver = $('select[name=driver_id]')
            var selectFrontLoading = $('select[name=front_loading_id]')

            btnDeleteUnit.off().click(deleteUnitFromList)
            selectOperator.off().on('change', handleChangeOperator)
            selectLoader.off().on('change', handleChangeLoader)
            inputLoaderHmAwal.off().on('change', handleChangeLoaderHm)
            inputLoaderHmAkhir.off().on('change', handleChangeLoaderHm)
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
            select2Initialize()
        })
    
        $.get(window.location.pathname+'/latest', function(data){
            if(data.units !== undefined){
                data.units.map(function(unit){
                    addUnit(unit)
                })
            }
        })
        
        btnAddUnit.click(function(){
            addUnit({houler_id: $(selectUnitElement).val()})
        })

        btnSubmit.click(function(){
            submitSetup(true)
        })
        btnReset.click(resetUnitSelected)
    }
    

    
    function detailPage(){
        function handleChangeLoaderHm(){
            var attrName = $(this).attr('name')
            var loaderID = $(this).closest('tr').find('input[name=loader_id]').val()
            var loaderHm = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            $('#table__list-setups').find('input[name=loader_id]').map(function(index){
                if (this.value == loaderID && currentIndex !== index) {
                    $(this).closest('tr').find('input[name='+attrName+']').val(loaderHm)
                }
            }) 
        }
        window.dtTableSetup = $('#table__list-setups').DataTable({
            paging: false,
            scrollX: true,
            "scrollCollapse": true,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_id', render: renderDriver },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', render: (value,a,data) => renderInputNumber('hourmeter_awal', value, data, {}, 'detail')},
                { data: 'hourmeter_akhir', render: (value,a,data) => renderInputNumber('hourmeter_akhir', value, data, {}, 'detail')},
                { data: 'kilometer_awal', render: (value,a,data) => renderInputNumber('kilometer_awal', value, data, {}, 'detail')},
                { data: 'kilometer_akhir', render: (value,a,data) => renderInputNumber('kilometer_akhir', value, data, {}, 'detail')},
                { data: 'loader_id', render: (value) => `<input style="max-width:80px" class="" name="loader_id" id="" value="${value}" disabled />`},   
                { data: 'loader_hourmeter_awal', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_awal', value, data, config, 'detail')},
                { data: 'loader_hourmeter_akhir', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_akhir', value, data, config, 'detail')},
                { data: 'operator_id', render: renderOperator},   
                { data: 'front_loading_id', render: renderFrontLoading},
                // { data: 'action', render: renderActionMonitorPage},   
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
            
            var inputLoaderHmAwal = $('input[name=loader_hourmeter_awal]')
            var inputLoaderHmAkhir = $('input[name=loader_hourmeter_akhir]')
            
            inputLoaderHmAwal.off().on('change', handleChangeLoaderHm)
            inputLoaderHmAkhir.off().on('change', handleChangeLoaderHm)
            
            select2Initialize()
        })

        $.get(window.location.pathname, function(data){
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
                url: window.location.pathname,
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
        select2Initialize()
    }

    function monitorPage(){
        function handleChangeLoader(){
            var loaderID = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            var data = dtTableSetup.row(currentIndex).data()
            var fieldOtherLoader = $('#table__list-setups').find('select[name=loader_id]').filter(function(index){
                return this.value == loaderID && currentIndex !== index
            }) 

            data.loader_id = loaderID
            
            if(fieldOtherLoader.length){
                operator = fieldOtherLoader.closest('tr').find('select[name=operator_id]')
                frontLoading = fieldOtherLoader.closest('tr').find('select[name=front_loading_id]')
                loaderHmAwal = fieldOtherLoader.closest('tr').find('input[name=loader_hourmeter_awal]')
                loaderHmAkhir = fieldOtherLoader.closest('tr').find('input[name=loader_hourmeter_akhir]')

                changeValueSelect2($(this).closest('tr').find('select[name=operator_id]'), {id: operator.val(), text: operator.first().find(':selected').text()})
                changeValueSelect2($(this).closest('tr').find('select[name=front_loading_id]'), {id: frontLoading.val(), text: frontLoading.first().find(':selected').text()})
                $(this).closest('tr').find('input[name=loader_hourmeter_awal]').val(loaderHmAwal.val()).trigger('change')
                $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').val(loaderHmAkhir.val()).trigger('change')
                // $(this).closest('tr').find('input[name=loader_hourmeter_awal]').prop('disabled', true)
                // $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').prop('disabled', true)
            } 
            // else {
            //     $(this).closest('tr').find('input[name=loader_hourmeter_awal]').prop('disabled', false)
            //     $(this).closest('tr').find('input[name=loader_hourmeter_akhir]').prop('disabled', false)
            // }
        }
        
        function handleChangeLoaderHm(){
            var attrName = $(this).attr('name')
            var loaderID = $(this).closest('tr').find('select[name=loader_id]').val()
            var loaderHm = $(this).val()
            var currentIndex = $(this).closest('tr').index()
            $('#table__list-setups').find('select[name=loader_id]').map(function(index){
                if (this.value == loaderID && currentIndex !== index) {
                    $(this).closest('tr').find('input[name='+attrName+']').val(loaderHm)
                }
            }) 
        }
        window.dtTableSetup = $('#table__list-setups').DataTable({
            paging: false,
            scrollX: true,
            "scrollCollapse": true,
            columns: [
                { data: 'no', render: (a,b,c,config) => config.row + 1 },
                { data: 'driver_id', render: renderDriver },
                { data: 'houler_id' },
                { data: 'hourmeter_awal', render: (value,a,data) => renderInputNumber('hourmeter_awal', value, data, {}, 'monitor')},
                { data: 'hourmeter_akhir', render: (value,a,data) => renderInputNumber('hourmeter_akhir', value, data, {}, 'monitor')},
                { data: 'kilometer_awal', render: (value,a,data) => renderInputNumber('kilometer_awal', value, data, {}, 'monitor')},
                { data: 'kilometer_akhir', render: (value,a,data) => renderInputNumber('kilometer_akhir', value, data, {}, 'monitor')},
                { data: 'loader_id', render: renderLoader},   
                { data: 'loader_hourmeter_awal', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_awal', value, data, config, 'monitor')},
                { data: 'loader_hourmeter_akhir', render: (value,a,data,config) => renderInputNumber('loader_hourmeter_akhir', value, data, config, 'monitor')},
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

            var selectLoader = $('select[name=loader_id]')
            var inputLoaderHmAwal = $('input[name=loader_hourmeter_awal]')
            var inputLoaderHmAkhir = $('input[name=loader_hourmeter_akhir]')
            
            selectLoader.off().on('change', handleChangeLoader)
            inputLoaderHmAwal.off().on('change', handleChangeLoaderHm)
            inputLoaderHmAkhir.off().on('change', handleChangeLoaderHm)
            
            select2Initialize()
        })

        var setupID = $('input[name=setup_id]').val()
        $.get(window.location.pathname+'/setup/'+setupID, function(data){
            console.log("TCL: monitorPage -> data", data)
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

        select2Initialize()
    }
    
    $(document).ready(function(){
        var pages = {
            '#page__setup': createPage,
            '#page__setup_detail': detailPage,
            '#page__monitor': monitorPage
        }

        $('#select__add_houler').select2({
            width: '100%'
        })

        Object.keys(pages).map(function(pageID){
            if($(pageID).length){
                pages[pageID]()
            }
        })

        createSelect2('#selected_supervisor', {
            url: '/api/persons',
            search: 'name',
            width: '100%',
            placeholder:'Pilih Supervisor',
            // params: {
            //     position: 'supervisor'
            // },
            result: function (item) {
                return Object.assign(item, {
                    id: item.id,
                    text: item.name
                });
            }
        })

        createSelect2('#selected_foreman', {
            url: '/api/persons',
            search: 'name',
            width: '100%',
            placeholder:'Pilih Foreman',
            // params: {
            //     position: 'foreman'
            // },
            result: function (item) {
                return Object.assign(item, {
                    id: item.id,
                    text: item.name
                });
            }
        })
    })

})(jQuery)
