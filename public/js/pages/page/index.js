var table = makeDataTable('#table-page', {
    processing: true,
    serverSide: true,
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: pageDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-anket').val();
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-page-crawal').val();
            data.link = $('#link-page-crawal').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'name', bSortable: true, className: 'text-center'},
        { data: 'link', bSortable: true, className: 'text-center'},
        { data: 'category_symbol_id', bSortable: true, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#name-page-crawal').on('keyup', function () {
    table.search(this.value).draw();
});
$('#link-page-crawal').on('keyup', function () {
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
