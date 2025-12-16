console.log('abc');
var table = makeDataTable('#table-image', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: imageDatatable,
        type: 'GET',
        data: function (data) {
            data._token = "{{ csrf_token() }}";
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'label', bSortable: false, className: ''},
        { data: 'path', bSortable: false, className: 'text-center'},
        { data: 'image_url', bSortable: false, className: ''},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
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
