@extends('Layout_user')

@section('title')
{{ $product->product_name }} - Chi Tiết Sản Phẩm
@endsection

@section('content')
    <div class="rts-chop-details-area rts-section-gap bg_light-1">
        <div class="container">
            <div class="shopdetails-style-1-wrapper">
                <div class="row g-5">
                    {{-- Khối chính - Ảnh & Thông tin sản phẩm --}}
                    <div class="col-xl-10 col-lg-10 col-md-12">
                        <div class="product-details-popup-wrapper in-shopdetails">
                            <div class="rts-product-details-section rts-product-details-section2 product-details-popup-section">
                                <div class="product-details-popup">
                                    <div class="details-product-area">
                                        {{-- Khu vực ảnh sản phẩm (Giả định lấy 1 ảnh chính và 4 ảnh phụ/thumbnail) --}}
                                        <div class="product-thumb-area">
                                            <div class="cursor"></div>
                                            {{-- Ảnh chính --}}
                                            <div class="thumb-wrapper one filterd-items figure" id="main-product-image">
                                                <div class="product-thumb zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('/uploads/product/' . $product->product_image) }})">
                                                    <img src="{{ asset('/uploads/product/' . $product->product_image) }}" alt="{{ $product->product_name }}">
                                                </div>
                                            </div>
                                            {{-- Thêm 4 ảnh phụ giả định --}}
                                            @foreach($images as $image)
                                                <div class="thumb-wrapper  filterd-items hide">
                                                    <div class="product-thumb zoom" onmousemove="zoom(event)" style="background-image: url({{ asset('/uploads/product/' . $image->gallery_image) }})">
                                                        <img src="{{ asset('/uploads/product/'. $image->gallery_image) }}" alt="product-thumb">
                                                    </div>
                                                </div>
                                            @endforeach
                                            {{-- Thumnail ảnh --}}
                                            <div class="product-thumb-filter-group">
                                                <div class="thumb-filter filter-btn active" data-show=".one"><img src="{{ asset('/uploads/product/' .$product->product_image) }}" alt="product-thumb-filter"></div>
                                                @foreach($images as $image)
                                                <div class="thumb-filter filter-btn" data-show=".two"><img src="{{ asset('/uploads/product/' . $image->gallery_image) }}" alt="product-thumb-filter"></div>
                                                @endforeach
                                            </div>
                                        </div>
                                        
                                        <div class="contents">
                                            {{-- Tình trạng sản phẩm và đánh giá --}}
                                            <div class="product-status">
                                                <span class="product-catagory">{{ $product->category->category_name ?? 'Không có danh mục' }}</span>
                                                <div class="rating-stars-group">
                                                    {{-- Hiển thị rating theo trường $product->rate (Nếu không tồn tại thì fallback về 0) --}}
                                                    @php
                                                        $rating = round($product->rate ?? 0);
                                                        $total_reviews = $product->reviews->count();
                                                    @endphp
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <div class="rating-star">
                                                            @if ($i <= $rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        </div>
                                                    @endfor
                                                    <span>({{ $total_reviews }} Đánh giá)</span>
                                                </div>
                                            </div>
                                            
                                            <h2 class="product-title">{{ $product->product_name }}</h2>
                                            
                                            {{-- Giá sản phẩm --}}
                                            @php
                                                $price = number_format($product->product_price_sale, 2);
                                                $old_price = number_format($product->product_price, 2);
                                            @endphp
                                            <span class="product-price mb--15 d-block" style="color: #DC2626; font-weight: 600;"> 
                                                ${{ $price }}
                                                @if ($product->sale_percent > 0)
                                                    <span class="old-price ml--15">${{ $old_price }}</span>
                                                @endif
                                            </span>
                                            
                                            {{-- Khu vực thêm giỏ hàng/yêu thích --}}
                                            <div class="product-bottom-action">
                                                    
                                                    <div class="cart-edits">
                                                        <div class="quantity-edit action-item">
                                                            <button type="button" class="button minus-btn"><i class="fal fa-minus"></i></button>
                                                            <input type="text" name="quantity" class="input quantity-input" value="1" min="1" max="{{ $product->product_quantity }}" />
                                                            <button type="button" class="button plus-btn"><i class="fal fa-plus"></i></button>
                                                        </div>
                                                    </div>
                                                    
                                                    <a href="javascript:void(0)"
                                                        class="rts-btn btn-primary radious-sm with-icon add-to-cart"
                                                        data-id="{{ $product->product_id }}">
                                                        <div class="btn-text">Thêm Giỏ Hàng</div>
                                                        <div class="arrow-icon">
                                                            <i class="fa-regular fa-cart-shopping"></i>
                                                        </div>
                                                    </a>
                                                
                                                
                                                {{-- Nút Wishlist (Giả định route wishlist.add) --}}
                                                @if(Auth::user())
                                                <div class="rts-btn btn-primary ml--20 single-action openuptip message-show-action add-to-wishlist {{ in_array($product->product_id, $listWishlist) ? "disabled" : ''}}" data-id="{{ $product->product_id }}" data-flow="up" title="Thêm vào danh sách yêu thích">
                                                    <i class="fa-light fa-heart"></i>
                                                </div>
                                                @endif
                                            </div>
                                            
                                            {{-- Thông tin chi tiết sản phẩm --}}
                                            <div class="product-uniques">
                                                <span class="catagorys product-unipue mb--10"><span style="font-weight: 400; margin-right: 10px;">Danh mục: </span> {{ $product->category->category_name ?? 'N/A' }}</span> 
                                                <span class="catagorys product-unipue mb--10"><span style="font-weight: 400; margin-right: 10px;">Số lượng: </span> {{ $product->product_quantity ?? 'N/A' }}</span> 
                                                <span class="catagorys product-unipue mb--10"><span style="font-weight: 400; margin-right: 10px;">Đã bán: </span> {{ $product->product_sold ?? 'N/A' }}</span> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Tab Mô tả / Thông tin bổ sung / Đánh giá --}}
                        <div class="product-discription-tab-shop mt--50">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Mô tả Sản phẩm</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Thông tin bổ sung</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tabt" data-bs-toggle="tab" data-bs-target="#profile-tab-panes" type="button" role="tab" aria-controls="profile-tab-panes" aria-selected="false">Đánh giá Khách hàng ({{ $total_reviews }})</button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="myTabContent">
                                {{-- Tab Product Details (Mô tả) --}}
                                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                    <div class="single-tab-content-shop-details">
                                        {{-- Mô tả đầy đủ --}}
                                        <p class="disc">
                                            {!! $product->product_desc !!}
                                        </p>
                                        {{-- Thêm nội dung chi tiết hơn (Giữ lại nội dung tĩnh mẫu và dịch) --}}
                                        <div class="details-row-2">
                                            <div class="left-area">
                                                
                                                <img src="{{ asset('/uploads/product/06.jpg') }}" alt="Sản phẩm minh họa">
                                            </div>
                                            <div class="right">
                                                <h4 class="title">Thịt viên gà kiểu Ý hoàn toàn tự nhiên</h4>
                                                <p class="mb--25">
                                                    Mô tả chi tiết bổ sung: Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas Vestibulum tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. ibero sit amet quam egestas semperAenean ultricies mi vitae est Mauris placerat eleifend.
                                                </p>
                                                <ul class="bottom-ul">
                                                    <li>Elementum sociis rhoncus aptent auctor urna justo (Điểm nổi bật 1)</li>
                                                    <li>Habitasse venenatis gravida nisl, sollicitudin posuere (Điểm nổi bật 2)</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Tab Additional Information (Thông tin bổ sung) --}}
                                <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                    <div class="single-tab-content-shop-details">
                                        <p class="disc">
                                            Thông tin bổ sung chung
                                        </p>
                                        <div class="table-responsive table-shop-details-pd">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Thuộc tính Sản phẩm</th>
                                                        <th>Giá trị</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td>Tên sản phẩm</td><td>{{ $product->product_name }}</td></tr>
                                                    <tr><td>Giá (Chưa KM)</td><td>{{ number_format($product->product_price + $product->product_price_sale, 2) }} đ</td></tr>
                                                    <tr><td>Số lượng trong kho</td><td>{{ $product->product_quantity }}</td></tr>
                                                    <tr><td>Sản phẩm đã bán</td><td>{{ $product->product_sold }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <p class="cansellation mt--20">
                                            <span> Hoàn trả/Hủy bỏ:</span> Sẽ không áp dụng thay đổi nào cho các sản phẩm đã được giao cho khách hàng. Nếu phát hiện vấn đề về chất lượng hoặc số lượng sản phẩm, khách hàng có thể hoàn trả/hủy đơn hàng ngay tại thời điểm giao hàng với sự chứng kiến của nhân viên giao hàng.
                                        </p>
                                        <p class="note">
                                            <span>Lưu ý:</span> Thời gian giao hàng có thể thay đổi tùy thuộc vào tình trạng hàng có sẵn trong kho.
                                        </p>
                                    </div>
                                </div>
                                
                                {{-- Tab Customer Reviews (Đánh giá Khách hàng) --}}
                                <div class="tab-pane fade" id="profile-tab-panes" role="tabpanel" aria-labelledby="profile-tabt" tabindex="0">
                                    <div class="single-tab-content-shop-details">
                                        <div class="product-details-review-product-style">
                                            {{-- Tổng quan Đánh giá --}}
                                            <div class="average-stars-area-left">
                                                <div class="top-stars-wrapper">
                                                    {{-- Hiển thị rating theo trường $product->rate --}}
                                                    <h4 class="review">{{ number_format($product->rate ?? 0, 1) }}</h4>
                                                    <div class="rating-disc">
                                                        <span>Điểm Đánh Giá</span>
                                                        <div class="stars">
                                                            @php $display_rating = round($product->rate ?? 0); @endphp
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fa-solid fa-star" style="{{ $i <= $display_rating ? 'color: gold;' : 'color: #ccc;' }}"></i>
                                                            @endfor
                                                            <span>({{ $total_reviews }} Đánh giá & {{ $total_reviews }} Xếp hạng)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- Biểu đồ đánh giá (Giữ lại cấu trúc tĩnh mẫu) --}}
                                                <div class="review-charts-details">
                                                    
                                                    <div class="single-review">
                                                        <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                                        <div class="single-progress-area-incard"><div class="progress"><div class="progress-bar wow fadeInLeft" role="progressbar" style="width: 80%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div></div></div>
                                                        <span class="pac">100%</span>
                                                    </div>
                                                    {{-- ... các review khác (Giả định) ... --}}
                                                </div>
                                            </div>
                                            
                                            
                                            {{-- Danh sách Reviews --}}
                                            <div class="review-list mt-5">
                                                <h3>Tất cả đánh giá</h3>
                                                @forelse ($product->reviews as $review)
                                                    <div class="single-review-item border-bottom py-3">
                                                        <h6>{{ $review->user->name ?? 'Người dùng ẩn danh' }}</h6>
                                                        <div class="rating-stars-group">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i class="fas fa-star" style="{{ $i <= $review->review_rating ? 'color: gold;' : 'color: #ccc;' }}"></i>
                                                            @endfor
                                                            <span class="ms-2">({{ $review->review_rating }} / 5)</span>
                                                        </div>
                                                        <p>{{ $review->review_desc }}</p>
                                                        <small class="text-muted">Đã đánh giá: {{ $review->created_at->diffForHumans() }}</small>
                                                    </div>
                                                @empty
                                                    <p>Chưa có đánh giá nào cho sản phẩm này.</p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
@endsection