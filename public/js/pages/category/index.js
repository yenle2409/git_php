var i = 1;
var table = makeDataTable('#table-category', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: categoryDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-anket').val();
            data._token = "{{ csrf_token() }}";
            data.name = $('#name-category').val();
            data.slug = $('#slug-category').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center' },
        { data: 'name', bSortable: true, className: 'text-center'},
        { data: 'slug', bSortable: false, className: 'text-center'},
        { data: 'parent_id', bSortable: false, className: 'text-center'},
        { data: 'sort_order', bSortable: false, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ],
    order: [
        [0, "desc"]
    ],
});
$('#name-category').on('keyup', function () {
    table.search(this.value).draw();
});
$('#slug-category').on('keyup', function () {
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
