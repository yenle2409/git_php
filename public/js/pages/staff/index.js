var i = 1;
var table = makeDataTable('#table-staff', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: staffDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-anket').val();
            data._token = "{{ csrf_token() }}";
            data.email = $('#email-staff').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center' },
        { data: 'first_name', bSortable: false, className: 'text-center'},
        { data: 'email', className: 'text-center', bSortable: false },
        { data: 'phone_number', className: 'text-center', bSortable: false },
        { data: 'role_id', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },

    ],
    order: [
        [0, "desc"]
    ],
});
$('#email-staff').on('keyup', function () {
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
