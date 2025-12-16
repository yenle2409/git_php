var table = makeDataTable('#table-user', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: userDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-user').val();
            data._token = "{{ csrf_token() }}";
            data.email = $('#email-user').val();
            data.phone_number = $('#phone-user').val();
        }
    },
    columns: [
        { data: 'id', bSortable: true, className: 'text-center'},
        { data: 'name', bSortable: true, className: 'text-center'},
        { data: 'email', bSortable: true, className: 'text-center'},
        { data: 'phone_number', bSortable: true, className: 'text-center'},
        { data: 'status', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#email-user').on('keyup', function () {
    table.search(this.value).draw();
});
$('#phone-user').on('keyup', function () {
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
