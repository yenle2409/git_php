var table = makeDataTable('#table-crawal-post', {
    ajax: {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: crawalPostDatatable,
        type: 'GET',
        data: function (data) {
            data.title = $('#title-user').val();
            data._token = "{{ csrf_token() }}";
            data.page = $('#page-crawal-post').val();
            data.date = $('#date-crawal-post').val();
            data.status = $('#status-crawal-post').val();
            data.symbol = $('#symbol-crawal-post').val();
        }
    },
    columns: [
        { data: 'checkbox', bSortable: false },
        { data: 'id', bSortable: true },
        { data: 'title', bSortable: true },
        { data: 'title_link', bSortable: true },
        { data: 'symbols', bSortable: false },
        { data: 'created_at', className: 'text-center', bSortable: false },
        { data: 'link_action', className: 'text-center', bSortable: false },
    ]
});
$('#page-crawal-post').on('change', function () {
    table.search(this.value).draw();
});
$('#date-crawal-post').on('change', function () {
    table.search(this.value).draw();
});
$('#status-crawal-post').on('change', function () {
    table.search(this.value).draw();
});
$('#symbol-crawal-post').on('change', function () {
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

var selected = [];
$('#select-all').click(function () {
    let isChecked = $(this).prop("checked");
    if (isChecked) {
        $('.select-checkbox').each(function () {
            $(this).prop('checked', true);
            selected.push($(this).attr('crawal_id'));
        });
        console.log(selected);
    } else {
        $('.select-checkbox').prop('checked', false);
        selected = [];
    }
    if (selected.length > 0) {
        $('#count-selected').text(selected.length);
        $('.action-selected').css('display', 'inline');
    } else {
        $('#count-selected').text(0);
        $('.action-selected').css('display', 'none');
    }
});
$('#table-crawal-post').on('click', '.select-checkbox', function () {
    let isChecked = $(this).prop("checked");
    let id = $(this).attr('crawal_id');
    const index = selected.indexOf(id);
    if (index > -1) {
        if (!isChecked) {
            selected.splice(index, 1);
        }
    } else {
        if (isChecked) {
            selected.push(id);
        }
    }
    if (selected.length > 0) {
        $('#count-selected').text(selected.length);
        $('.action-selected').css('display', 'inline');
    } else {
        $('#count-selected').text(0);
        $('.action-selected').css('display', 'none');
    }
});

$(".delete-post").click(function () {
    $('#modal-confirm-delete-all').modal('show');
})
$('.btn-delete-all').click(function (e) {
    e.preventDefault();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });
    $.ajax({
        url: deletePost,
        method: 'post',
        data: {
            post_ids: JSON.stringify(selected)
        },
        success: function (result) {
            $('#modal-confirm-delete-all').modal('hide');
            if(result){
                $('#modal-confirm-delete-all').modal('hide');
                $('#modal-confirm-success').modal('show');              
            }else{
                alert('Thất bại');
            }
        }
    });
});

$('.btn-confirm-success').click(function(){
    location.reload();
});
