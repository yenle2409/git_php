var table = makeDataTable('#table-forex', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: forexDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-forex').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'name', bSortable: true, className: ''},
        { data: 'price', bSortable: false, className: 'text-center'},
        { data: 'ratio', bSortable: false, className: 'text-center'},
        { data: 'chg', bSortable: false, className: 'text-center'},
        { data: 'bid', bSortable: false, className: 'text-center'},
        { data: 'ask', bSortable: false, className: 'text-center'},
        { data: 'top', bSortable: false, className: 'text-center'},
        { data: 'bottom', bSortable: false, className: 'text-center'},
        { data: 'evaluate', bSortable: false, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#name-forex').on('keyup', function () {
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
