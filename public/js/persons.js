function Person(type) {
    if(['foreman', 'supervisor', 'driver-operator'].indexOf(type) < 0) {
        throw "Invalid Type"
    }

    this.type = type
    this.datatableColumns = []
    this.modals = {
        edit: '#modal__edit',
        delete: '#modal__delete'
    }

    this.buttons = {
        create: '#btn__create_' + type,
        update: '#btn__update_' + type,
        delete: '#btn__delete_' + type
    }

    this.attributes = ['name', 'employee_id']
}

Person.prototype.registerElements = function(elements){
    this.modals = elements.modals
    this.buttons = elements.buttons
    this.inputs = elements.inputs
}

Person.prototype.getAttribute = function(event){
    var attributes = {}
    var _this = this
    this.attributes.map(function(attr){
        Object.assign(attributes, {[attr]: $('#'+event+'_'+attr+'_'+_this.type).val()})
    })

    return attributes
}

Person.prototype.create = function(){
    var inputName = $('#create_name_'+this.type)
    var inputEmployeeID = $('#create_employee_id_'+this.type)
    var btn = $(this.buttons.create)

    btn.prop('disabled', true).find('i').removeClass('fa-plus').addClass('fa-spin fa-spinner')
    $.ajax({
        url: window.location.pathname,
        method: 'POST',
        data: this.getAttribute('create'),
        success: function(response,b,c){
            btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
            window.dtTable.ajax.reload()
            $(inputName).val('').trigger('change');
            $(inputEmployeeID).val('').trigger('change');
            swal("Berhasil", response.data.name + ' berhasil ditambahkan', "success");
        },
        error(response){
            btn.prop('disabled', false).find('i').addClass('fa-plus').removeClass('fa-spin fa-spinner')
            swal('Gagal', response.responseJSON.message, 'error')
        }
    })
}

Person.prototype.update = function(){
    var _this = this
    var btn = $(this.buttons.update)
    btn.prop('disabled', true).find('i').removeClass('fa-save').addClass('fa-spin fa-spinner')
    $.ajax({
        url: window.location.pathname + '/' + $(this.buttons.update).data('id'),
        method: 'PATCH',
        data: this.getAttribute('edit'),
        success:function(response){
            btn.prop('disabled', true).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
            $('#edit_name_'+this.type).val('')
            $('#edit_employee_id_'+this.type).val('')
            $(_this.modals.edit).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil diperbarui', "success");
        },
        error(response){
            btn.prop('disabled', true).find('i').addClass('fa-save').removeClass('fa-spin fa-spinner')
            swal('Gagal', response.responseJSON.message, 'error')
        }
    })
}

Person.prototype.delete = function(){
    var _this = this
    var inputID = $(this.modals.delete).find('input[name=id]')
    var btn = $(this.buttons.delete)
    btn.prop('disabled', true).find('i').removeClass('fa-plus').addClass('fa-spin fa-spinner')

    $.ajax({
        url: window.location.pathname + '/' + inputID.val(),
        method: 'DELETE',
        success: function(response){
            btn.prop('disabled', false).find('i').addClass('fa-trash').removeClass('fa-spin fa-spinner')
            inputID.val('')
            $(_this.modals.delete).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil dihapus', "success");
        },
        error(response){
            btn.prop('disabled', false).find('i').addClass('fa-trash').removeClass('fa-spin fa-spinner')
            if(response.status == 500){
                swal('Gagal', 'Anda tidak dapat menghapus data yang menjadi rujukan data lain.', 'error')
                $(_this.modals.delete).modal('hide')
        }else{
                swal('Gagal', response.responseJSON.message, 'error')
            }
        }
    })
}

Person.prototype.initialize = function(){
    
    window.dtTable = $('#table__' + this.type).DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: window.location.pathname,
        },
        columns: this.datatableColumns
    })
    
    var _this = this
    $('#create_name_'+this.type).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4 || $('#create_employee_id_'+_this.type).val() == ''
        $(_this.buttons.create).prop('disabled', condition)         
    });
    $('#create_employee_id_'+this.type).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4 || $('#create_name_'+_this.type).val() == ''
        $(_this.buttons.create).prop('disabled', condition)         
    });

    $('#edit_name_'+this.type).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4 || $('#edit_employee_id_'+_this.type).val() == ''
        $(_this.buttons.update).prop('disabled', condition)
    })
    $('#edit_employee_id_'+this.type).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4 || $('#edit_name_'+_this.type).val() == ''
        $(_this.buttons.update).prop('disabled', condition)
    })

    $(this.buttons.create).click(() => this.create())
    $(this.buttons.update).click(() => this.update())
    $(this.buttons.delete).click(() => this.delete())

    function assignEventToButton(){
        $('.btn__show_edit').click(function(){
            var data = $(this).data('content')
            console.log("TCL: assignEventToButton -> $('#edit_name_'+_this.type)", '#edit_name_'+_this.type)
            $('#edit_name_'+_this.type).val(data.name)
            $('#edit_employee_id_'+_this.type).val(data.employee_id)
            $(_this.buttons.update).data('id', data.id)
        })

        $('.btn__show_delete').click(function(){
            var data = $(this).data('content')
            $(_this.modals.delete).find('input[name=id]').val(data.id)
            $('#detail_name').html(data.name+' '+data.employee_id)
        })
    }
    
    window.dtTable.on('draw.dt', assignEventToButton)

}