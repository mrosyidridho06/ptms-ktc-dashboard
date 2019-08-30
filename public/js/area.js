(function($){
    $(document).ready(function(){

        

        var deleteArea = function(){
            console.log('IMA HERE')
            var form = $('#delete-form')
            console.log("TCL: deleteArea -> form", form)
            form.attr('action', form.attr('action')+'/'+$(this).data('id'))
        }
        
        var buttonAction = function(a,b,data){
            return `
            <div class="dropdown">
                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Pilih Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="/unit/create?area=${data.id}"><i class="fa fa-truck"></i> Tambah Unit</a>
                    <a class="dropdown-item" href="/area/${data.id}/edit"><i class="fa fa-pencil"></i> Edit</a>
                    <a class="dropdown-item ${data.is_deleteable ? 'delete_area':'disabled'}" href="#" ${data.is_deleteable ? 'data-toggle="modal" data-target="#modal_delete" data-id="'+data.id+'"' : '' }><i class="fa fa-trash"></i> Hapus</a>
                </div>
            </div>
            `
        }

        var datatable = $('#table__areas').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/area',
            order: [[4, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',orderable: false, searchable: false},
                { data: 'name', name: 'name' },
                { data: 'disposal_name', name: 'disposal_name'},
                { data: 'front_loading', name: 'front_loading'},
                { data: 'distance', name: 'distance'},
                { data: 'action', orderable: false, render: buttonAction  },
            ]
        })

        datatable.on('draw.dt', function(){
            $('#table__areas').find('.delete_area').on('click', deleteArea);
        })

    })
})(jQuery)