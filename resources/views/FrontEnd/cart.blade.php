@extends('Layout_user')

@section('title')
Cart
@endsection

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
.cart-item{
    padding: 15px 40px;
}
.subtotal span{
    width: 105px;
}
.swal2-show{
    border-radius: 15px;
    border: 3px solid #629d23;
}
.swal2-confirm{
    background: #629d23!important;
}
.rts-cart-list-area{
    border: 2px solid #629d23;
}
</style>
<div class="rts-cart-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row g-5">
            <!-- LEFT -->
            <div class="col-xl-9 col-lg-12 col-md-12 col-12 order-2 order-xl-1 order-lg-2 order-md-2 order-sm-2">
                <div class="rts-cart-list-area">

                    <!-- HEADER -->
                    <div class="single-cart-area-list head">
                        <div class="product-main">
                            <p>Sản phẩm</p>
                        </div>
                        <div class="price"><p>Giá</p></div>
                        <div class="quantity"><p>Số Lượng</p></div>
                        <div class="subtotal"><p>Tổng</p></div>
                    </div>

                    <!-- ITEMS -->
                    @forelse($items as $item)
                        <div class="single-cart-area-list main cart-item"
                            data-id="{{ $item->id }}"
                            data-price="{{ $item->price }}">

                            <!-- PRODUCT -->
                            <div class="product-main-cart d-flex align-items-center">
                                <!-- REMOVE -->
                                <div class="close section-activation btn-remove">
                                    <i class="fa-regular fa-x"></i>
                                </div>

                                <!-- IMAGE -->
                                <div class="thumbnail" style="width:80px;margin-right:40px;">
                                    <img src="/uploads/product/{{ $item->product_image }}"
                                        style="width:100%;object-fit:cover"
                                        alt="">
                                </div>

                                <!-- INFO -->
                                <div class="information">
                                    <h6 class="title">{{ $item->product_name }}</h6>
                                </div>
                            </div>

                            <!-- PRICE -->
                            <div class="price">
                                <p>{{ number_format($item->price) }} đ</p>
                            </div>

                            <!-- QUANTITY -->
                            <div class="quantity">
                                <div class="quantity-edit">
                                    <input type="text" class="input qty-input" min="1" value="{{ $item->qty }}">
                                    <div class="button-wrapper-action">
                                        <button class="button"><i class="fa-regular fa-chevron-down qty-btn minus btn-minus"></i></button>
                                        <button class="button plus">+<i class="fa-regular fa-chevron-up qty-btn plus btn-plus"></i></button>
                                    </div>
                                </div>
                            </div>

                            <!-- SUBTOTAL -->
                            <div class="subtotal">
                                <p class="row-subtotal">
                                    {{ number_format($item->price * $item->qty) }} đ
                                </p>
                            </div>
                        </div>
                        @empty
                        <p class="cart-empty">Giỏ hàng trống</p>
                        @endforelse

                    <!-- CLEAR -->
                    <div class="bottom-cupon-code-cart-area">
                        <a href="javascript:void(0)"
                           class="rts-btn btn-primary mr--50 clear-cart">
                            Xoá giỏ hàng
                        </a>
                    </div>

                </div>
            </div>

            <!-- RIGHT -->
            <div class="col-xl-3 col-lg-12 col-md-12 col-12 order-1 order-xl-2 order-lg-1 order-md-1 order-sm-1">
                <div class="cart-total-area-start-right">
                    <h5 class="title">Tổng Giỏ Hàng</h5>
                    <div class="subtotal">
                        <span>Tổng</span>
                        <h6 class="price" id="cart-total">
                            {{ number_format($total) }} đ
                        </h6>
                    </div>
                    <div class="subtotal">
                        <span>Giảm giá</span>
                        <h6 class="price" id="cart-total">
                            0 đ
                        </h6>
                    </div>
                    <div class="subtotal">
                        <span>Vận chuyển</span>
                        <h6 class="price" id="cart-total">
                            Miễn Phí
                        </h6>
                    </div>

                    <div class="bottom">
                        <div class="wrapper">
                            <span>Tổng thanh toán</span>
                            <h6 class="price" id="cart-total-bottom">
                                {{ number_format($total) }} đ
                            </h6>
                        </div>
                        <div class="button-area">
                            <a href="{{ route(CHECKOUT_INDEX) }}"
                               class="rts-btn btn-primary" style="text-align: center;">
                                Thanh Toán
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ================= ROUTES CONST ================= */
const CART_ROUTE = {
    updateQty : '{{ route(CART_UPDATE_QTY) }}',
    remove    : '{{ route(CART_REMOVE_ITEM) }}',
    clear     : '{{ route(CART_CLEAR) }}'
};
const CSRF = '{{ csrf_token() }}';

/* ================= HELPER ================= */
function formatMoney(num) {
    return Number(num).toLocaleString('vi-VN') + ' đ';
}

function recalcRow(row, qty) {
    let price = parseInt(row.data('price'));
    let subtotal = price * qty;
    row.find('.row-subtotal').text(formatMoney(subtotal));
}

function recalcTotal() {
    let total = 0;
    $('.cart-item').each(function () {
        let price = parseInt($(this).data('price'));
        let qty = parseInt($(this).find('.qty-input').val());
        total += price * qty;
    });

    $('#cart-total').text(formatMoney(total));
    $('#cart-total-bottom').text(formatMoney(total));
    loadMiniCart();
}
function showMesageSuccess(mesage) {
    $('.message-success-after-ajax').text(mesage);
    $(".successfully-addedin-wishlist-layout").show(3);
    $("#anywhere-home").addClass("bgshow");

    setTimeout(() => {
        const alert = $('.successfully-addedin-wishlist-layout');
        if (alert) {
            alert.css("display", "none");
            $("#anywhere-home").removeClass("bgshow");
        }
    }, 1000);
}
function updateCartQty(row, qty) {
    $.post(CART_ROUTE.updateQty, {
        id: row.data('id'),
        qty: qty,
        _token: CSRF
    }, function (res) {
        // OPTIONAL: update subtotal realtime
        if (res.subtotal) {
            row.find('.row-subtotal').text(res.subtotal + ' đ');
        }
        if (res.total) {
            $('#cart-total, #cart-total-bottom').text(res.total + ' đ');
        }
        let mesage = 'Cập nhật số lượng thành công';
        showMesageSuccess(mesage);
    });
}
/* ================= CHANGE QTY INPUT ================= */
$(document).on('change', '.qty-input', function () {
    let row = $(this).closest('.cart-item');
    let qty = Math.max(1, parseInt($(this).val()) || 1);

    $(this).val(qty);
    recalcRow(row, qty);
    recalcTotal();
    updateCartQty(row, qty);
});

/* ================= PLUS ================= */
$(document)
.on('click', '.btn-plus', function (e) {
    e.preventDefault();

    let input = $(this).closest('.quantity-edit').find('.qty-input');
    let row   = $(this).closest('.cart-item');

    let qty = (parseInt(input.val()) || 1);
    input.val(qty);
    recalcRow(row, qty);
    recalcTotal();
    updateCartQty(row, qty);
});


/* ================= MINUS ================= */
$(document)
.on('click', '.btn-minus', function (e) {
    e.preventDefault();

    let input = $(this).closest('.quantity-edit').find('.qty-input');
    let row   = $(this).closest('.cart-item');

    let qty = Math.max(1, (parseInt(input.val()) || 1));
    input.val(qty);
    recalcRow(row, qty);
    recalcTotal();
    updateCartQty(row, qty);
});


/* ================= REMOVE ITEM ================= */
$(document).on('click', '.btn-remove', function () {
    let row = $(this).closest('.cart-item');

    Swal.fire({
        title: 'Xoá sản phẩm?',
        text: 'Bạn có chắc chắn muốn xoá sản phẩm này?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xoá',
        cancelButtonText: 'Huỷ'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(CART_ROUTE.remove, {
                id: row.data('id'),
                _token: CSRF
            }, function () {
                row.slideUp(300, function () {
                    row.remove();
                    recalcTotal();
                });
            });
        }
    });
});

/* ================= CLEAR CART ================= */
$(document).on('click', '.clear-cart', function () {
    Swal.fire({
        title: 'Xoá toàn bộ giỏ hàng?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xoá hết',
        cancelButtonText: 'Huỷ'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(CART_ROUTE.clear, {_token: CSRF}, function () {
                location.reload();
            });
        }
    });
});
</script>


@endsection
