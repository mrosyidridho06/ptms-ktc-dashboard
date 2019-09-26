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

    this.attributes = ['name']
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
    var input = $('#create_name_'+this.type)
    console.log("TCL: Person.prototype.create -> input", input)
    console.log("TCL: Person.prototype.create -> input", this.getAttribute('create'))
    $.ajax({
        url: window.location.pathname,
        method: 'POST',
        data: this.getAttribute('create'),
        success: function(response,b,c){
            window.dtTable.ajax.reload()
            $(input).val('');
            swal("Berhasil", response.data.name + ' berhasil ditambahkan', "success");
        },
        error(response){
            swal('Gagal', response.responseJSON.message, 'error')
        }
    })
}

Person.prototype.update = function(){
    var _this = this
    $.ajax({
        url: window.location.pathname + '/' + $(this.buttons.update).data('id'),
        method: 'PATCH',
        data: this.getAttribute('edit'),
        success:function(response){
            $('#edit_name_'+this.type).val('')
            $(_this.modals.edit).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil diperbarui', "success");
        },
        error(response){
            swal('Gagal', response.responseJSON.message, 'error')
        }
    })
}

Person.prototype.delete = function(){
    var _this = this
    var inputID = $(this.modals.delete).find('input[name=id]')
    console.log("TCL: Person.prototype.delete -> window.location.pathname", window.location.pathname + '/' + inputID.val())
    $.ajax({
        url: window.location.pathname + '/' + inputID.val(),
        method: 'DELETE',
        success: function(response){
        console.log("TCL: Person.prototype.delete -> response", response)
            inputID.val('')
            $(_this.modals.delete).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil dihapus', "success");
        },
        error(response){
            swal('Gagal', response.responseJSON.message, 'error')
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
        var condition = $(this).val() == '' || $(this).val().length <  4
        $(_this.buttons.create).prop('disabled', condition)         
    });

    $('#edit_name_'+this.type).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4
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
            $(_this.buttons.update).data('id', data.id)
        })

        $('.btn__show_delete').click(function(){
            var data = $(this).data('content')
            $(_this.modals.delete).find('input[name=id]').val(data.id)
            $('#detail_name').html(data.name)
        })
    }
    
    window.dtTable.on('draw.dt', assignEventToButton)

}