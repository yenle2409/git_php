var table = makeDataTable('#table-dividend', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: dividendDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.company_name = $('#name-dividend').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'company_name', bSortable: true, className: ''},
        { data: 'notification_date', bSortable: false, className: 'text-center'},
        { data: 'effective_date', bSortable: false, className: 'text-center'},
        { data: 'value', bSortable: false, className: 'text-center'},
        { data: 'unit', bSortable: false, className: 'text-center'},
        { data: 'price', bSortable: false, className: 'text-center'},
        { data: 'ratio', bSortable: false, className: 'text-center'},
        { data: 'note', bSortable: false, className: 'text-center'},
        { data: 'status', bSortable: false, className: 'text-center'},
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#name-dividend').on('keyup', function () {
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
