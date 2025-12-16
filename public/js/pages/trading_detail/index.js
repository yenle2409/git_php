var table = makeDataTable('#table-trading-detail', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: tradingDetailDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
            data.trading = $('#trading').val()
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'evaluate', bSortable: true},
        { data: 'ratio', bSortable: false},
        { data: 'target_price',bSortable: false },
        { data: 'target_profit',bSortable: false },
        { data: 'open_position',bSortable: false },
        { data: 'point',bSortable: false },
        { data: 'status',bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#trading').on('change', function () {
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
