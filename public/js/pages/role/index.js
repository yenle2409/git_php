var i = 1;
var table = makeDataTable('#table-role', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: roleSymbolDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-anket').val();
            data._token = "{{ csrf_token() }}";
            data.display_name = $('#name-role').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center' },
        { data: 'display_name', bSortable: true, className: 'text-center'},
        { data: 'link_action', className: 'text-center', bSortable: false },
    ],
    order: [
        [0, "desc"]
    ],
});
$('#name-role').on('keyup', function () {
    table.search(this.value).draw();
});
function deleteItem(id, url) {
    let urlDelete = url;
    $('#modal-confirm-delete').modal('show');
    $('#form-delete').attr('action', urlDelete);
}

//search anket by title
$('#form-filter-anket').on('submit', function (e) {
    table.draw();
    e.preventDefault();
});
