function Person(type) {
    if(['foreman', 'supervisor', 'driver/operator'].indexOf(type) < 0) {
        throw "Invalid Type"
    }

    this.type = type
    this.datatableColumns = []
}

Person.prototype.registerElements = function(elements){
    this.modals = elements.modals
    this.buttons = elements.buttons
    this.inputs = elements.inputs
}

Person.prototype.create = function(){
    var input = this.inputs.create
    $.ajax({
        url: window.location.pathname,
        method: 'POST',
        data: {
            name: $(input).val()
        },
        success: function(response,b,c){
            window.dtTable.ajax.reload()
            $(input).val('');
            swal("Berhasil", response.data.name + ' berhasil ditambahkan', "success");
        }
    })
}

Person.prototype.update = function(){
    var _this = this
    $.ajax({
        url: window.location.pathname + '/' + $(this.buttons.update).data('id'),
        method: 'PATCH',
        data: {name: $(this.inputs.edit).val()},
        success:function(response){
            $(_this.inputs.edit).val('')
            $(_this.modals.edit).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil diperbarui', "success");
        }
    })
}

Person.prototype.delete = function(){
    var _this = this
    $.ajax({
        url: window.location.pathname + '/' + $(this.inputs.delete).val(),
        method: 'DELETE',
        success: function(response){
            $(_this.inputs.delete).val('')
            $(_this.modals.delete).modal('hide')
            window.dtTable.ajax.reload()
            swal("Berhasil", response.data.name + ' berhasil dihapus', "success");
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
    $(this.inputs.create).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4
        $(_this.buttons.create).prop('disabled', condition)         
    });

    $(this.inputs.edit).on('keyup change', function(){
        var condition = $(this).val() == '' || $(this).val().length <  4
        $(_this.buttons.update).prop('disabled', condition)
    })

    $(this.buttons.create).click(() => this.create())
    $(this.buttons.update).click(() => this.update())
    $(this.buttons.delete).click(() => this.delete())

    function assignEventToButton(){
        $('.btn__show_edit').click(function(){
            var data = $(this).data('content')
            $(_this.inputs.edit).val(data.name)
            $(_this.buttons.update).data('id', data.id)
        })

        $('.btn__show_delete').click(function(){
            var data = $(this).data('content')
            $(_this.inputs.delete).val(data.id)
            $('#detail_name').html(data.name)
        })
    }
    
    window.dtTable.on('draw.dt', assignEventToButton)

}