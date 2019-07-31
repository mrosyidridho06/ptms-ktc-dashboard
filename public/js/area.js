(function($){
    $(document).ready(function(){
        var buttonAction = function(a,b,data){
            return `
            <div class="dropdown">
                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Pilih Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="/unit/create?area=${data.id}"><i class="fa fa-truck"></i> Tambah Unit</a>
                    <a class="dropdown-item" href="#"><i class="fa fa-pencil"></i> Edit</a>
                    <a class="dropdown-item" href="#"><i class="fa fa-trash"></i> Hapus</a>
                </div>
            </div>
            `
        }
        
        $('#table__areas').DataTable({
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
    })
})(jQuery)