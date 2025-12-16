var table = makeDataTable('#table-category-symbol', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: categorySymbolDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-anket').val();
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-category-symbol').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center' },
        { data: 'name', bSortable: true, className: 'text-center'},
        { data: 'description', bSortable: false, className: 'text-center'},
        { data: 'type', bSortable: false, className: 'text-center'},
        { data: 'symbols', bSortable: false },
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ],
    order: [
        [0, "desc"]
    ],
});
$('#name-category-symbol').on('keyup', function () {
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
