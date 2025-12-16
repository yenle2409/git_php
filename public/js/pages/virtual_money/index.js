var table = makeDataTable('#table-money', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: virtualMoneyDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-money').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'name', bSortable: true, className: ''},
        { data: 'price', bSortable: false, className: 'text-center'},
        { data: 'ratio', bSortable: false, className: 'text-center'},
        { data: 'capital', bSortable: false, className: 'text-center'},
        { data: 'transaction', bSortable: false, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#name-money').on('keyup', function () {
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
