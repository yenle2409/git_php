var table = makeDataTable('#table-config', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: configDatatable,
        type: 'GET',
        data: function (data) {
            data.code = $('#config-code').val();
            data.name = $('#config-name').val();
            data._token = "{{ csrf_token() }}";
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'name', bSortable: true, className: 'text-center'},
        { data: 'code', bSortable: true},
        { data: 'value', bSortable: false},
        { data: 'status', bSortable: false},
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#config-code').on('keyup', function () {
    table.search(this.value).draw();
});
$('#config-name').on('keyup', function () {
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
