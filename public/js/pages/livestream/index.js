var table = makeDataTable('#table-livestream', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: livestreamDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.day = $('#day-livestream').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'title', bSortable: true, className: 'text-center'},
        { data: 'link', bSortable: false, className: 'text-center'},
        { data: 'day', bSortable: false, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#day-livestream').on('change', function () {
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
