@extends('Layout_user')

@section('title')
Wishlist
@endsection

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* Cập nhật/Thêm style cho Wishlist */
.wishlist-item-row {
    padding: 15px 40px;
    /* Đảm bảo các hàng đồng nhất */
}
.swal2-show{
    border-radius: 15px;
    border: 3px solid #629d23;
}
.swal2-confirm{
    background: #629d23!important;
}
.rts-cart-list-area.wishlist{
    border: 2px solid #629d23;
}
/* Điều chỉnh flex-basis cho các cột trong Wishlist */
.single-cart-area-list.head.wishlist > div,
.single-cart-area-list.main.wishlist-item-row > div {
    /* Đặt cơ sở flex-basis cho các cột để căn chỉnh */
    flex-basis: 0;
    flex-grow: 1;
}

.single-cart-area-list.head.wishlist > .product-main,
.single-cart-area-list.main.wishlist-item-row > .product-main-cart {
    flex-basis: 45%; /* Cột Sản phẩm chiếm khoảng 45% */
    flex-grow: 0;
    max-width: 45%;
}
.single-cart-area-list.head.wishlist > .price,
.single-cart-area-list.main.wishlist-item-row > .price {
    flex-basis: 20%; /* Cột Giá chiếm 20% */
    flex-grow: 0;
    max-width: 20%;
}
/* Loại bỏ cột Quantity và Subtotal */
.single-cart-area-list.head.wishlist > .quantity,
.single-cart-area-list.head.wishlist > .subtotal,
.single-cart-area-list.main.wishlist-item-row > .quantity,
.single-cart-area-list.main.wishlist-item-row > .subtotal {
    display: none;
}
.single-cart-area-list.head.wishlist > .button-area,
.single-cart-area-list.main.wishlist-item-row > .button-area {
    flex-basis: 35%; /* Cột Hành động chiếm 35% */
    flex-grow: 0;
    max-width: 35%;
    display: flex;
    justify-content: center; /* Căn giữa nút */
    align-items: center;
}

</style>
<div class="account-tab-area-start rts-section-gap">
    <div class="container-2">
        <div class="row">
<div class="rts-cart-area rts-section-gap bg_light-1">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-12"><h3>Danh Sách Sản Phẩm Yêu Thích</h3></div>
            <div class="col-lg-12">
                {{-- Thêm class "wishlist" để áp dụng style tùy chỉnh --}}
                <div class="rts-cart-list-area wishlist"> 
                    
                    {{-- Thêm class "wishlist" để áp dụng style tùy chỉnh --}}
                    <div class="single-cart-area-list head wishlist"> 
                        <div class="product-main">
                            <p>SẢN PHẨM</p>
                        </div>
                        <div class="price" style="flex-basis: 22%;">
                            <p>GIÁ</p>
                        </div>
                        {{-- Cột Hành động --}}
                        <div class="button-area" style="flex-basis: 22%;">
                            <p>HÀNH ĐỘNG</p> 
                        </div>
                    </div>

                    @forelse($wishlists as $wishlist)
                    {{-- Giả định $wishlist chứa thông tin sản phẩm và wishlist_id --}}
                    <div class="single-cart-area-list main wishlist-item-row item-parent"
                        data-wishlist-id="{{ $wishlist->wishlist_id }}"
                        data-product-id="{{ $wishlist->pro_id }}">
                        
                        <div class="product-main-cart d-flex align-items-center">
                            {{-- Nút Xóa (Close) --}}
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
                                <span>Đã bán: {{ $wishlist->product_sold ?? 'N/A' }}</span>
                                <p>Tình trạng: 
                                    @if($wishlist->product_quantity > 0)
                                        <span class="text-success">Còn hàng</span>
                                    @else
                                        <span class="text-danger">Hết hàng</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="price"  style="flex-basis: 22%;">
                            <p class="current-price">
                                {{ number_format($wishlist->product_price) }} đ
                            </p>
                            @if($wishlist->product_price_sale > 0)
                                <p class="old-price" style="text-decoration: line-through; color: #999; font-size: 0.8em;">
                                    {{ number_format($wishlist->product_price + $wishlist->product_price_sale) }} đ
                                </p>
                            @endif
                        </div>
                        
                        <div class="button-area"  style="flex-basis: 22%;">
                             <a href="javascript:void(0)"
                                class="rts-btn btn-primary radious-sm with-icon add-to-cart"
                                data-id="{{ $wishlist->product_id }}">
                                <div class="btn-text">Thêm Giỏ Hàng</div>
                                <div class="arrow-icon">
                                    <i class="fa-regular fa-cart-shopping"></i>
                                </div>
                            </a>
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
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
/* ================= ROUTES CONST ================= */
const WISHLIST_ROUTE = {
    remove    : '{{ route(WISHLIST_REMOVE) }}',
    addToCart : '{{ route(WISHLIST_REMOVE) }}' 
};
const CSRF = '{{ csrf_token() }}';

/* ================= HELPER ================= */
function showMesageSuccess(mesage) {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: mesage,
        showConfirmButton: false,
        timer: 1500
    });
    // Giả định hàm loadMiniCart() tồn tại và dùng để cập nhật giỏ hàng nhỏ
    if (typeof loadMiniCart === 'function') {
        loadMiniCart();
    }
}

/* ================= REMOVE ITEM WISHLIST (AJAX) ================= */
$(document).on('click', '.btn-remove-wishlist', function () {
    let row = $(this).closest('.wishlist-item-row');
    let wishlistId = row.data('wishlist-id');

    Swal.fire({
        title: 'Xoá sản phẩm?',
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
                            // Nếu không còn sản phẩm nào, reload trang hoặc hiển thị thông báo trống
                            if ($('.wishlist-item-row').length === 0) {
                                location.reload(); 
                            }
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
    let row = $(this).closest('.wishlist-item-row');
    let productId = row.data('product-id');
    let wishlistId = row.data('wishlist-id');
    
    let btn = $(this);
    btn.prop('disabled', true).html('<div class="btn-text">Đang thêm...</div>');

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
                // Xóa mục wishlist khỏi giao diện nếu Controller báo đã xóa thành công
                if(res.removed_from_wishlist) {
                    row.slideUp(300, function () {
                        row.remove();
                    });
                }
                showMesageSuccess(res.message || 'Đã thêm sản phẩm vào giỏ hàng!');
                
                // Nếu không xóa khỏi wishlist, bật lại nút
                if (!res.removed_from_wishlist) {
                    btn.prop('disabled', false).html('<div class="btn-text">Thêm vào Cart</div><div class="arrow-icon"><i class="fa-regular fa-cart-shopping"></i></div>');
                } else if ($('.wishlist-item-row').length === 1) { // Chỉ còn 1 item vừa bị xóa
                    location.reload(); 
                }
                
            } else {
                Swal.fire('Lỗi', res.message || 'Sản phẩm đã hết hàng hoặc có lỗi xảy ra', 'error');
                btn.prop('disabled', false).html('<div class="btn-text">Thêm vào Cart</div><div class="arrow-icon"><i class="fa-regular fa-cart-shopping"></i></div>');
            }
        },
        error: function () {
            Swal.fire('Lỗi', 'Không thể kết nối đến server.', 'error');
            btn.prop('disabled', false).html('<div class="btn-text">Thêm vào Cart</div><div class="arrow-icon"><i class="fa-regular fa-cart-shopping"></i></div>');
        }
    });
});
</script>


@endsection