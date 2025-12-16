<div class="popular-product-weekly-seller-item rts-section-gap bg_light-1" style="padding-top:0px;">
    
    <div class="container-2 single-new-offer-area-border-weekly-selstyle mt--60" stype="margin-top:0px!important;">
        @if(count($products) > 0)
        <div class="row">
            <div class="col-lg-12">
                <div class="title-area-between mb--15">
                    <h2 class="title-left">
                        {{ $title }}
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
         <b>Không có sản phẩm nào của</b>  
         </div>
        @endif

    </div>
  
</div>