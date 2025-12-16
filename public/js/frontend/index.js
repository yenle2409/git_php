$(document).ready(function () {
    var visit = localStorage.getItem('is_complete_form');
    let is_open_ads = true;
    var form  = $('.button-open-form').length;
    if (visit != "1" && form >0) {
        $('.button-open-form').click();
        is_open_ads = false;
    }
    if (is_open_ads){
        $('.button-open-modal').click();
    }

    $("#newModalForm").validate({
        rules: {
            fullname: {
                required: true,
                minlength: 2,
                maxlength: 50,
            },
            phone_number: {
                required: true,
                minlength: 8,
                maxlength: 20,
            },
            email: {
                required: true,
                email: true
            },
            action: {
                maxlength: 255
            }
        },
        messages: {
            fullname: {
                required: "Nhập họ tên",
                minlength: "Họ tên phải nhiều hơn 2 kí tự",
                maxlength: "Nhập tối đa 50 kí tự"
            },
            phone_number: {
                required: "Nhập số điện thoại",
                minlength: "Số điện thoại phải nhiều hơn 8 kí tự",
                maxlength: "Nhập tối đa 20 kí tự"
            },
            email: {
                required: "Nhập email",
                email: "Email không đúng định dạng"
            },
            action: {
                required: "Nhập email",
                maxlength: "Nhập tối đa 255 kí tự"
            }
        }
    });

    $("#newModalForm").submit(function () {
        var name = $('#fullname').val();
        var phone_number = $('#phone_number').val();
        var email = $('#email').val();
        var other = $('#action').val();
        localStorage.setItem("is_complete_form", "1");
        request = $.ajax({
            url: "/api/telegram/sendMessage",
            type: "post",
            data: {
                fullname: name,
                phone_number: phone_number,
                email: email,
                other: other
            }
        });
        request.done(function (response, textStatus, jqXHR) {
            // Log a message to the console
            console.log("send message success");
        });

        // Callback handler that will be called on failure
        request.fail(function (jqXHR, textStatus, errorThrown) {
            // Log the error to the console
            console.error(
                "Send Fail " +
                textStatus, errorThrown
            );
        });

        // Callback handler that will be called regardless
        // if the request failed or succeeded
        request.always(function () {
            // Reenable the inputs
            console.log("send message completed");
        });
    });
});