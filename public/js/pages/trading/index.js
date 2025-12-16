var table = makeDataTable('#table-trading', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: tradingDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-trading').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'signal_names', bSortable: true, className: 'text-center'},
        { data: 'description', bSortable: false, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#name-trading').on('keyup', function () {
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
