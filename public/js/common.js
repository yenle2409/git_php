$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function confirmDelete() {
    var conf = confirm("Are you sure you want to delete this entry?");
    return conf;
}

setTimeout(function () {
    $(".alert-flash").remove();
}, 5000);

$('form').submit(function () {
    $(this).find("button[type='submit']").prop('disabled', true);
});

function confirmDeleteStore() {
    var conf = confirm('この店舗を削除しても宜しいですか？');
    return conf;
}

function confirmDeleteShelf() {
    var conf = confirm('この棚を削除しても宜しいですか？');
    return conf;
}

function confirmDeleteImage() {
    var conf = confirm('この画像を削除しても宜しいですか？');
    return conf;
}

$(".bell-notification").click(function () {
    $(".list-notification").toggle();
});