@extends('Layout_user')

@section('title')
    {{ $title ?? 'Kết Quả Tìm Kiếm' }}
@endsection

@section('head-scripts')
<style>
    /* ------------------------------------------------ */
    /* MÀU CHỦ ĐẠO */
    /* ------------------------------------------------ */
    :root {
        --main-color: #629d23; /* Màu xanh chủ đạo */
        --border-color-default: #d0d0d0;
    }

    /* ------------------------------------------------ */
    /* CẢI THIỆN GIAO DIỆN LỌC GIÁ MIN/MAX */
    /* ------------------------------------------------ */
    .rts-single-widget.widget-price-filter {
        border: 1px solid var(--border-color-default) !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .price-input-area {
        display: flex;
        gap: 12px;
        margin-bottom: 15px;
        flex-wrap: nowrap;
    }
    /* Sửa xung đột inline style bằng cách override tại đây */
    .price-input-area .single-input {
        flex-grow: 1;
        width: 50%; 
        border: none !important; /* Loại bỏ inline border xung đột */
        margin: 0 !important; /* Loại bỏ inline margin xung đột */
    }
    
    /* Thêm border cho input box để đồng nhất */
    .price-input-area .single-input:first-child input {
        border-color: #629d23; /* Áp dụng border cho input đầu tiên */
        border-radius: 5px;
    }
    .price-input-area .single-input:last-child input {
        border-color: #629d23; /* Áp dụng border cho input thứ hai */
        border-radius: 5px;
    }

    .price-input-area label {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        text-align: left;
        padding: 0 !important; /* Loại bỏ inline padding xung đột */
    }
    
    .price-input-area .single-input input {
        width: 100%;
        padding: 10px 10px;
        border: 1px solid var(--border-color-default); /* Viền mặc định */
        border-radius: 6px;
        text-align: left;
        font-size: 15px;
        transition: border-color 0.3s;
    }
    .price-input-area .single-input input:focus {
        border-color: var(--main-color); /* Màu xanh khi focus */
        outline: none;
        box-shadow: 0 0 0 1px var(--main-color); /* Thêm box-shadow nhẹ */
    }
    .filter-price-form .rts-btn {
        padding: 10px;
        font-weight: bold;
    }

    /* ------------------------------------------------ */
    /* CẢI THIỆN GIAO DIỆN THANH LỌC TRÊN CÙNG */
    /* ------------------------------------------------ */
    .filter-area-right {
        gap: 10px;
    }
    .filter-area-right .form-select {
        min-width: 160px;
        padding: 8px 25px 8px 10px;
        border-radius: 4px;
        border: 1px solid var(--border-color-default); /* Viền mặc định */
        transition: border-color 0.3s;
    }
    .filter-area-right .form-select:focus {
        border-color: var(--main-color); /* Màu xanh khi focus */
        box-shadow: 0 0 0 1px var(--main-color);
        outline: none;
    }
    .filter-area-right a.rts-btn.btn-secondary {
        padding: 8px 15px;
        border-color: var(--main-color); /* Viền nút Reset */
        color: var(--main-color);
        background-color: transparent;
    }
    .filter-area-right a.rts-btn.btn-secondary:hover {
        background-color: var(--main-color);
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="rts-product-main-area rts-section-gap">
    <div class="container"> 
        <div class="row">

            {{-- CỘT 1: SIDEBAR LỌC (3/12) --}}
            <div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12"> 
                <div class="rts-sidebar-section">
                    
                    {{-- WIDGET LỌC THEO GIÁ (INPUT MIN/MAX) --}}
                    <div class="rts-single-widget widget-price-filter mb-4 p-3 border rounded">
                        <h6 class="title-widget mb-3">Lọc Theo Giá</h6>
                        <div class="content-wrapper">
                            <form action="{{ route(PRODUCT_SEARCH) }}" method="GET" class="filter-price-form">
                                {{-- Giữ lại các tham số tìm kiếm cũ --}}
                                @foreach(request()->except(['min_price', 'max_price', 'page']) as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach

                                <div class="price-input-area" style="display:flex;">
                                    <div class="single-input" style="border:1px solid #629d23; border-radius:5px; margin:5px;">
                                        <label for="min_price" style="padding:13px;">Giá min</label>
                                        <input type="number" id="min_price" name="min_price" value="{{ request('min_price', '') }}" min="0" placeholder="0">
                                    </div>
                                    <div class="single-input" style="border:1px solid #629d23; border-radius:5px; margin:5px;">
                                        <label for="max_price" style="padding:13px;">Giá max</label>
                                        <input type="number" id="max_price" name="max_price" value="{{ request('max_price') }}" min="0" placeholder="Không giới hạn">
                                    </div>
                                </div>

                                <button type="submit" class="rts-btn btn-primary w-100 mt-2">Áp dụng Lọc Giá</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            
            {{-- CỘT 2: NỘI DUNG CHÍNH (9/12) --}}
            <div class="col-xl-9 col-lg-8 col-md-12 col-sm-12 col-12">
                
                {{-- THANH LỌC TRÊN CÙNG --}}
                <div class="rts-shop-top-filter-area mb-4 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        
                        <div class="sort-filter-area mb-2 mb-lg-0">
                            <span class="showing-results">Hiển thị {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} trên tổng số {{ $products->total() }} kết quả</span>
                        </div>
                        
                        <div class="filter-area-right d-flex align-items-center">
                            <form action="{{ route(PRODUCT_SEARCH) }}" method="GET" class="d-flex align-items-center">
                                {{-- Giữ lại tất cả các tham số lọc --}}
                                @foreach(request()->except(['sort', 'category_id', 'page']) as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach
                                
                                {{-- LỌC THEO DANH MỤC (SELECT ĐƠN) --}}
                                <div class="single-dropdown-filter" style="margin-right: 10px;">
                                    <select name="category_id" onchange="this.form.submit()" class="form-control form-select">
                                        {{-- Tùy chọn MẶC ĐỊNH 'Tất cả danh mục' --}}
                                        <option value="" {{ (string)request('category_id') === '' ? 'selected' : '' }}>-- Tất cả danh mục --</option>
                                        @foreach($categories ?? [] as $category)
                                            {{-- Đảm bảo so sánh string với string để tránh lỗi casting --}}
                                            <option value="{{ $category->category_id }}" {{ (string)request('category_id') === (string)$category->category_id ? 'selected' : '' }}>
                                                {{ $category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- LỌC THEO SẮP XẾP --}}
                                <div class="single-dropdown-filter" style="margin-right: 10px;">
                                    <select name="sort" onchange="this.form.submit()" class="form-control form-select">
                                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                                    </select>
                                </div>
                                
                                {{-- Nút Reset Tất cả --}}
                                <a href="{{ route(PRODUCT_SEARCH, ['keyword' => request('keyword')]) }}" class="rts-btn btn-secondary ml-2" style ="height:41px; border-radius:5px;">Bỏ lọc</a>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- HIỂN THỊ KẾT QUẢ SẢN PHẨM & PHÂN TRANG --}}
                @if(count($products) > 0)
                    @include('FrontEnd.product_grid', ['products' => $products, 'listWishlist' => $listWishlist ?? [], 'title' => $title])
                @else
                    <div class="alert alert-warning text-center">
                        <p>Không tìm thấy sản phẩm nào phù hợp với tiêu chí tìm kiếm/lọc.</p>
                        @if (!empty($keyword))
                            <p>Đã tìm kiếm với từ khóa: <strong>"{{ $keyword }}"</strong></p>
                        @endif
                    </div>
                @endif
                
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