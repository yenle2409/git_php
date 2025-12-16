@extends('Layout_user')
@section('title')
{{$blog->title}}
@endsection
@section('content')

    <div class="blog-sidebar-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 order-lg-1 order-md-2 order-sm-2 order-2">
                    <div class="blog-details-area-1">
                        <div class="thumbnail">
                            <img src="/uploads/blog/{{ $blog->image }}" alt="" style = "height: 300px; width: 100%;">
                        </div>
                        <div class="body-content-blog-details">
                            <div class="top-tag-time">
                                <div class="single">
                                    <i class="fa-solid fa-clock"></i>
                                    <span>{{date('d-m-Y')}}</span>
                                </div>
                                
                            </div>
                            <h1 class="title">{{ $blog->title }}</h1>
                            <p class="disc">
                                <b>{{ $blog->description }}</b>
                            </p>
                            
                            
                            <p class="disc">
                                {!! $blog->content !!}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 pl--60 order-lg-2 order-md-1 order-sm-1 order-1 pl_md--10 pl_sm--10 rts-sticky-column-item">

                    <div class="blog-sidebar-single-wized with-title">
                        <h4 class="title">Danh Mục Trà</h4>
                        <div class="category-main-wrapper" style="height:450px; overflow:scroll;">
                            @foreach($categories as $category)
                            <a href = "{{ route(CATEGORY_PRODUCT, [$category->category_slug]) }}"></a>
                                <div class="single-category-area">
                                    <img src="/uploads/category/{{ $category->category_icon }}" style="width:30px; height:30px; margin-right:30px;">
                                    <p> {{ $category->category_name }}</p>
                                </div>
                            </a>
                            @endforeach
                            
                        </div>
                    </div>
                    <div class="blog-sidebar-single-wized with-title">
                        <h4 class="title">Blog Mới Nhất</h4>
                        <div class="latest-post-small-area-wrapper">
                            @foreach($blogs as $blog_new)
                            <div class="single-latest-post-area">
                                <a href="{{ route(BLOG_DETAIL, [$blog_new->slug]) }}" class="thumbnail">
                                    <img src="/uploads/blog/{{ $blog_new->image }}" alt="thumbnail" style = "height:70px; width:70px">
                                </a>
                                <div class="inner-content-area">
                                    <div class="icon-top-area">
                                        <i class="fa-light fa-clock"></i>
                                        <span>{{ date('d-m-Y', strtotime($blog_new->created_at)) }}</span>
                                    </div>
                                    <a href="{{ route(BLOG_DETAIL, [$blog_new->slug]) }}">
                                        <h5 class="title-sm-blog">
                                            {{ $blog_new->title }}
                                        </h5>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="blog-sidebar-single-wized with-add bg_image">
                        <div class="add-are-content">
                            <span class="pre">Giảm giá cuối tuàn</span>
                            <h5 class="title">
                                Sản phẩm hữu cơ <br>
                                <span>An toàn tuyệt đối</span>
                            </h5>
                            <a href="#" class="shop-now-goshop-btn">
                                <span class="text">Mua ngay</span>
                                <div class="plus-icon">
                                    <i class="fa-sharp fa-regular fa-plus"></i>
                                </div>
                                <div class="plus-icon">
                                    <i class="fa-sharp fa-regular fa-plus"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection