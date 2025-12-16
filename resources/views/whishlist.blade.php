@extends('Layout_user')

@section('title')
Danh sách yêu thích
@endsection

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* Giữ lại các style tùy chỉnh */
.wishlist-item{
    padding: 15px 40px;
}
.swal2-show{
    border-radius: 15px;
    border: 3px solid #629d23;
}
.swal2-confirm{
    background: #629d23!important;
}
.rts-wishlist-list-area{
    border: 2px solid #629d23;
}
/* Căn giữa nút "Thêm vào giỏ" */
.add-to-cart-action {
    display: flex;
    align-items: center;
    justify-content: center; /* Căn giữa nút */
}
/* Điều chỉnh độ rộng cột */
.rts-wishlist-list-area .single-wishlist-area-list.head > div:nth-child(2),
.rts-wishlist-list-area .single-wishlist-area-list.main > div:nth-child(2) {
    flex-basis: 20%; /* Cột giá */
}
.rts-wishlist-list-area .single-wishlist-area-list.head > div:nth-child(3),
.rts-wishlist-list-area .single-wishlist-area-list.main > div:nth-child(3) {
    flex-basis: 20%; /* Cột hành động */
}
</style>
<div class="rts-cart-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row g-5">
            <div class="col-12">
                <div class="rts-wishlist-list-area">

                    <div class="single-cart-area-list head single-wishlist-area-list">
                        <div class="product-main">
                            <p>Sản phẩm</p>
                        </div>
                        <div class="price"><p>Giá</p></div>
                        <div class="add-to-cart-action"><p>Hành động</p></div> 
                    </div>

                    @forelse($wishlists as $wishlist)
                    {{-- Giả định $wishlist chứa thông tin sản phẩm (product) và wishlist_id --}}
                    <div class="single-cart-area-list main wishlist-item single-wishlist-area-list"
                        data-wishlist-id="{{ $wishlist->wishlist_id }}"
                        data-product-id="{{ $wishlist->pro_id }}"
                        data-product-price="{{ $wishlist->product_price_sale }}">

                        <div class="product-main-cart d-flex align-items-center">
                            <div class="close section-activation btn-remove-wishlist">
                                <i class="fa-regular fa-x"></i>
                            </div>

                            <div class="thumbnail" style="width:80px;margin-right:40px;">
                                <img src="/uploads/product/{{ $wishlist->product_image }}"
                                    style="width:100%;object-fit:cover"
                                    alt="{{ $wishlist->product_name }}">
                            </div>

                            <div class="information">
                                <h6 class="title">{{ $wishlist->product_name }}</h6>
                                <p>Tình trạng: 
                                    @if($wishlist->product_quantity > 0)
                                        <span class="text-success">Còn hàng</span>
                                    @else
                                        <span class="text-danger">Hết hàng</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="price">
                            @if($wishlist->sale_percent > 0)
                                <p class="old-price" style="text-decoration: line-through; color: #999;">
                                    {{ number_format($wishlist->product_price) }} đ
                                </p>
                                <p class="current-price text-danger">
                                    {{ number_format($wishlist->product_price_sale) }} đ
                                </p>
                            @else
                                <p class="current-price">
                                    {{ number_format($wishlist->product_price) }} đ
                                </p>
                            @endif
                        </div>

                        <div class="add-to-cart-action">
                            <button class="rts-btn btn-primary btn-add-to-cart"
                                @if($wishlist->product_quantity <= 0) disabled @endif>
                                <i class="fa-solid fa-shopping-cart"></i> Thêm vào giỏ
                            </button>
                        </div>
                    </div>
                    @empty
                    <p class="cart-empty text-center p-5">Danh sách yêu thích trống.</p>
                    @endforelse

                </div>
                </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> {{-- Đảm bảo đã include jQuery --}}

<script>
/* ================= ROUTES CONST ================= */
const WISHLIST_ROUTE = {
    remove    : '{{ route("wishlist.remove") }}', // Cần tạo route này
    // Cần tạo route này để thêm vào giỏ hàng từ wishlist
    addToCart : '{{ route("cart.addFromWishlist") }}' 
};
const CSRF = '{{ csrf_token() }}';

/* ================= HELPER ================= */
function formatMoney(num) {
    return Number(num).toLocaleString('vi-VN') + ' đ';
}
function showMesageSuccess(mesage) {
    // Giả định bạn có một Toast/Alert/Modal hiển thị thông báo
    console.log(mesage); 
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: mesage,
        showConfirmButton: false,
        timer: 1500
    });
    // Thay thế bằng logic hiển thị thông báo thực tế của bạn
    // $(".successfully-addedin-wishlist-layout").show(3);
    // $("#anywhere-home").addClass("bgshow");
    // setTimeout(() => { ... }, 1000);
}
/* ================= REMOVE ITEM WISHLIST (AJAX) ================= */
$(document).on('click', '.btn-remove-wishlist', function () {
    let row = $(this).closest('.wishlist-item');
    let wishlistId = row.data('wishlist-id');

    Swal.fire({
        title: 'Xoá sản phẩm khỏi danh sách?',
        text: 'Bạn có chắc chắn muốn xoá sản phẩm này khỏi danh sách yêu thích?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xoá',
        cancelButtonText: 'Huỷ'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: WISHLIST_ROUTE.remove,
                method: 'POST',
                data: {
                    wishlist_id: wishlistId,
                    _token: CSRF
                },
                success: function (res) {
                    if (res.success) {
                        row.slideUp(300, function () {
                            row.remove();
                            showMesageSuccess(res.message || 'Đã xoá sản phẩm khỏi Wishlist');
                            // Cần cập nhật lại số lượng Wishlist ở Header nếu có
                        });
                    } else {
                        Swal.fire('Lỗi', res.message || 'Có lỗi xảy ra khi xoá', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Lỗi', 'Không thể kết nối đến server.', 'error');
                }
            });
        }
    });
});

/* ================= ADD TO CART (AJAX) ================= */
$(document).on('click', '.btn-add-to-cart', function () {
    let row = $(this).closest('.wishlist-item');
    let productId = row.data('product-id');
    let wishlistId = row.data('wishlist-id'); // Lấy wishlistId để xóa sau khi thêm vào giỏ

    // Tắt nút để tránh double-click
    let btn = $(this).prop('disabled', true).text('Đang thêm...'); 

    $.ajax({
        url: WISHLIST_ROUTE.addToCart,
        method: 'POST',
        data: {
            pro_id: productId,
            wishlist_id: wishlistId, // Truyền ID để xóa mục wishlist trong Controller
            _token: CSRF
        },
        success: function (res) {
            if (res.success) {
                // Tùy chọn: Xóa mục wishlist sau khi thêm thành công vào giỏ
                if(res.removed_from_wishlist) {
                    row.slideUp(300, function () {
                        row.remove();
                        // Cần cập nhật lại số lượng Wishlist/Cart ở Header nếu có
                    });
                }
                showMesageSuccess(res.message || 'Đã thêm sản phẩm vào giỏ hàng!');
                loadMiniCart(); // Giả định hàm này cập nhật MiniCart
            } else {
                Swal.fire('Lỗi', res.message || 'Sản phẩm đã hết hàng hoặc có lỗi xảy ra', 'error');
                btn.prop('disabled', false).text('Thêm vào giỏ');
            }
        },
        error: function () {
            Swal.fire('Lỗi', 'Không thể kết nối đến server.', 'error');
            btn.prop('disabled', false).text('Thêm vào giỏ');
        }
    });
});
</script>


@endsection