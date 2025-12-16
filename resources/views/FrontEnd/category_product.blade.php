@extends('Layout_user')
@section('title')
  Home
@endsection
@section(section: 'content')
<style>
    .category_active{
        border: 2px solid #629d23;
        border-radius: 6px;
    }
</style>
<!-- rts categorya area start -->
<div class="rts-category-area rts-section-gapTop">
    <div class="container-2" style="margin-bottom:40px;">
        <div class="row">
            <div class="col-lg-12">
                <div class="title-area-between">
                    <h2 class="title-left mb--0">
                        Danh Mục Trà
                    </h2>
                    <div class="next-prev-swiper-wrapper">
                        <div class="swiper-button-prev"><i class="fa-regular fa-chevron-left"></i></div>
                        <div class="swiper-button-next"><i class="fa-regular fa-chevron-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="cover-card-main-over">
                    <!-- rts category area satart -->
                    <div class="rts-caregory-area-one ">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="category-area-main-wrapper-one">
                                        <div class="swiper mySwiper-category-1 swiper-data" data-swiper='{
                                            "spaceBetween":12,
                                            "slidesPerView":7,
                                            "loop": true,
                                            "speed": 1000,
                                            "navigation":{
                                                "nextEl":".swiper-button-next",
                                                "prevEl":".swiper-button-prev"
                                                },
                                            "breakpoints":{
                                            "0":{
                                                "slidesPerView":2,
                                                "spaceBetween": 12},
                                            "320":{
                                                "slidesPerView":2,
                                                "spaceBetween":12},
                                            "480":{
                                                "slidesPerView":3,
                                                "spaceBetween":12},
                                            "640":{
                                                "slidesPerView":4,
                                                "spaceBetween":12},
                                            "840":{
                                                "slidesPerView":4,
                                                "spaceBetween":12},
                                            "1140":{
                                                "slidesPerView":7,
                                                "spaceBetween":12}
                                            }
                                        }'>
                                            <div class="swiper-wrapper">
                                                @foreach($allCategory as $ctg)
                                                <div class="swiper-slide {{ ($category->category_id == $ctg->category_id) ? 'category_active' : '' }}">
                                                    <div class="single-category-one">
                                                        <a href="{{ route(CATEGORY_PRODUCT, [$ctg->category_slug] )}}">
                                                        <img src="/uploads/category/{{ $ctg->category_icon }}" alt="category">
                                                        <p>{{ $ctg->category_name }}</p>
                                                        </a>
                                                    </div>
                                                </div>
                                                @endforeach
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- rts category area end -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- rts categorya area end -->

<div class="popular-product-weekly-seller-item rts-section-gap bg_light-1">
    
    <div class="container-2 single-new-offer-area-border-weekly-selstyle mt--60">
        @if(count($products) > 0)
        <div class="row">
            <div class="col-lg-12">
                <div class="title-area-between mb--15">
                    <h2 class="title-left">
                        {{ $category->category_name }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="tab-content" id="myTabContentd">
                    <!-- first tabs area start-->
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tabz">
                        <div class="row g-4 mt--0">
                            @foreach($products as $product)
                            <div class="col-lg-20 col-md-3 col-sm-6 col-12">
                                <div class="single-shopping-card-one deals-of-day">
                                    @if($product->sale_percent)
                                        <div class="onsale-offer">
                                            <span>Đang sale {{ $product->sale_percent }} %</span>
                                        </div>
                                    @endif
                                    <div class="image-and-action-area-wrapper">
                                        <a href="{{ route(PRODUCT_DETAIL, [$product->product_slug]) }}" class="thumbnail-preview">
                                            <img src="/uploads/product/{{ $product->product_image }}" alt="grocery">
                                        </a>
                                        <div class="action-share-option">
                                            @if(Auth::user())
                                                <div class="single-action openuptip message-show-action add-to-wishlist {{ in_array($product->product_id, $listWishlist) ? "disabled" : ''}}" data-id="{{ $product->product_id }}" data-flow="up" title="Thêm vào danh sách yêu thích">
                                                    <i class="fa-light fa-heart"></i>
                                                </div>
                                            @endif
 
                                            <div class="single-action openuptip cta-quickview product-details-popup-btn quick-view-product" data-id="{{ $product->product_id }}" data-flow="up" title="Xem nhanh">
                                                <i class="fa-regular fa-eye"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="body-content">
                                        <div class="start-area-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <a href="{{ route(PRODUCT_DETAIL, [$product->product_slug]) }}">
                                            <h4 class="title">{{ $product->product_name }}</h4>
                                        </a>
                                        <span class="availability">Đã bán : {{ $product->product_sold }} sản phẩm</span>
                                        <div class="price-area">
                                            <span class="current">{{ number_format($product->product_price) .' đ' }}</span>
                                            @if($product->product_price_sale)
                                                <div class="previous">{{ number_format($product->product_price + $product->product_price_sale) . ' đ' }}</div>
                                            @endif
                                        </div>
                                        <div class="cart-counter-action">
                                            <a href="javascript:void(0)" class="rts-btn btn-primary radious-sm with-icon add-to-cart" data-id="{{ $product->product_id }}">
                                                <div class="btn-text">
                                                    Thêm Giỏ Hàng
                                                </div>
                                                <div class="arrow-icon">
                                                    <i class="fa-regular fa-cart-shopping"></i>
                                                </div>
                                                <div class="arrow-icon">
                                                    <i class="fa-regular fa-cart-shopping"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach 
                        </div>
                    </div>
                    <!-- first tabs area start-->
                </div>
            </div>
        </div>
        @if($products->hasPages())
                {{ $products->links('vendor.pagination.paginate') }}
            @endif
        @else
        <div class="col-lg-12">
         <b>Không có sản phẩm nào của {{ $category->category_name }}</b>  
         </div>
        @endif

    </div>
  
</div>
@endsection
