@extends('Layout_user')
@section('title')
    {{ $title ?? 'Kết Quả Tìm Kiếm' }}
@endsection
@section('content')

<div class="rts-product-main-area rts-section-gap">
    <div class="container-2">
        <div class="row">

            {{-- ================================================= --}}
            {{-- CỘT 1: SIDEBAR LỌC (WIDGETS) --}}
            {{-- ================================================= --}}
            <div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12 pr_md--0 pr_sm--0">
                <div class="rts-sidebar-section">
                    
                    {{-- WIDGET LỌC THEO GIÁ --}}
                    <div class="rts-single-widget widget-price-filter">
                        <h6 class="title-widget">Lọc Theo Giá</h6>
                        <div class="content-wrapper">
                            {{-- FORM LỌC GIÁ --}}
                            <form action="{{ route(PRODUCT_SEARCH) }}" method="GET" class="filter-form">
                                {{-- Giữ lại các tham số tìm kiếm cũ (keyword, category_id,...) --}}
                                @if(request()->has('keyword'))
                                    <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                                @endif
                                
                                {{-- Range Slider (sử dụng thư viện JS, ở đây chỉ là cấu trúc HTML) --}}
                                <div class="price-range-slider">
                                    <div id="slider-range"></div>
                                    <div class="price-input-area">
                                        <div class="single-input">
                                            <span>Giá min</span>
                                            <input type="number" id="min_price" name="min_price" value="{{ request('min_price', 0) }}">
                                        </div>
                                        <div class="single-input">
                                            <span>Giá max</span>
                                            <input type="number" id="max_price" name="max_price" value="{{ request('max_price', 1000000) }}">
                                        </div>
                                    </div>
                                    <button type="submit" class="rts-btn btn-primary mt-3">Lọc</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    {{-- WIDGET LỌC THEO DANH MỤC (Tùy chọn) --}}
                    <div class="rts-single-widget widget-category">
                        <h6 class="title-widget">Danh Mục Sản Phẩm</h6>
                        <ul class="product-category-list">
                            {{-- Lặp qua danh sách Categories được truyền từ Controller --}}
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route(PRODUCT_SEARCH, array_merge(request()->query(), ['category_id' => $category->id])) }}" 
                                   class="{{ (int)request('category_id') === $category->id ? 'category_active' : '' }}">
                                    {{ $category->category_name }}
                                </a>
                            </li>
                            @endforeach
                            {{-- Thêm logic 'View All' nếu cần --}}
                        </ul>
                    </div>

                </div>
            </div>
            
            {{-- ================================================= --}}
            {{-- CỘT 2: NỘI DUNG CHÍNH & THANH LỌC TRÊN CÙNG --}}
            {{-- ================================================= --}}
            <div class="col-xl-9 col-lg-8 col-md-12 col-sm-12 col-12">
                
                {{-- THANH LỌC TRÊN CÙNG (FILTER BAR) --}}
                <div class="rts-shop-top-filter-area">
                    <div class="filter-area-left">
                        <div class="sort-filter-area">
                            <span class="showing-results">Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of {{ $products->total() }} results</span>
                        </div>
                    </div>
                    
                    {{-- DROPDOWN LỌC THEO CATEGORY, BRAND, SORTING --}}
                    <div class="filter-area-right">
                        {{-- Form lọc chính, dùng GET --}}
                        <form action="{{ route(PRODUCT_SEARCH) }}" method="GET" class="filter-sort-form">
                            {{-- Đảm bảo giữ lại các tham số hiện có (keyword, min_price, max_price,...) --}}
                            @foreach(request()->except(['sort', 'category_id', 'page']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            
                            {{-- LỌC THEO CATEGORY TRÊN THANH LỌC --}}
                            <div class="single-dropdown-filter">
                                <select name="category_id" onchange="this.form.submit()">
                                    <option value="">Tất cả Danh mục</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (int)request('category_id') === $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- LỌC THEO THƯƠNG HIỆU (Nếu có) --}}
                            <div class="single-dropdown-filter">
                                <select name="brand_id">
                                    <option value="">Tất cả Thương hiệu</option>
                                    {{-- Thêm options brands ở đây --}}
                                </select>
                            </div>
                            
                            {{-- LỌC THEO SẮP XẾP --}}
                            <div class="single-dropdown-filter">
                                <select name="sort" onchange="this.form.submit()">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Sắp xếp: Mới nhất</option>
                                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Sắp xếp: Giá tăng dần</option>
                                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Sắp xếp: Giá giảm dần</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="rts-btn btn-primary ml-2">Lọc</button>
                            <a href="{{ route(PRODUCT_SEARCH) }}" class="rts-btn btn-secondary ml-2">Reset</a>
                        </form>
                    </div>
                </div>                                <div class="price-input-area" style="display:flex;">
                                    <div class="single-input" style="border:1px solid #629d23; border-radius:5px; margin:5px;">
                                        <label for="min_price" style="padding:13px;">Giá min</label>
                                        <input type="number" id="min_price" name="min_price" value="{{ request('min_price', '') }}" min="0" placeholder="0">
                                    </div>
                                    <div class="single-input" style="border:1px solid #629d23; border-radius:5px; margin:5px;">
                                        <label for="max_price" style="padding:13px;">Giá max</label>
                                        <input type="number" id="max_price" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="Không giới hạn">
                                    </div>
                                </div>

                {{-- HIỂN THỊ KẾT QUẢ SẢN PHẨM --}}
                @include('FrontEnd.product_grid', data: ['products' => $products, 'listWishlist', $listWishlist, 'title'=> $title])
                
                {{-- PHÂN TRANG --}}
                @if($products->hasPages())
                    <div class="row mt-5">
                        <div class="col-lg-12 d-flex justify-content-center">
                            {{ $products->links('vendor.pagination.paginate') }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

@endsection