@extends('Layout_user')
@section('title')
 Blog
@endsection
@section('content')
<style>
    .category_active{
        border: 2px solid #629d23;
        border-radius: 6px;
    }
    /* Thêm style cho phân trang */
    .rts-pagination-area {
        margin-top: 40px; 
        text-align: center;
    }
    .rts-pagination-area .pagination {
        display: flex;
        justify-content: center;
        list-style: none;
        padding: 0;
    }
    .rts-pagination-area .page-item {
        margin: 0 5px;
    }
    .rts-pagination-area .page-link {
        display: block;
        padding: 8px 15px;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
    }
    .rts-pagination-area .page-item.active .page-link {
        background-color: #629d23;
        border-color: #629d23;
        color: white;
    }
    .rts-pagination-area .page-item.disabled .page-link {
        color: #aaa;
        pointer-events: none;
        background-color: #f7f7f7;
        border-color: #eee;
    }
</style>

    <div class="rts-blog-area rts-section-gap bg_white bg_gradient-tranding-items">
        <div class="container">
            <div class="row g-5">
                @foreach($blogs as $blog)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 col-12">
                    <!-- single blog area start -->
                    <div class="single-blog-style-card-border">
                        <a href="{{ route(BLOG_DETAIL, [$blog->slug]) }}" class="thumbnail">
                            <img src="/uploads/blog/{{ $blog->image }}" alt="blog-area">
                        </a>
                        <div class="inner-content-body">
                            <div class="tag-area">
                                <div class="single">
                                    <i class="fa-light fa-clock"></i>
                                    <span>{{ date('d-m-Y', strtotime($blog->created_at)) }}</span>
                                </div>
                                
                            </div>
                            <a class="title-main" href="{{ route(BLOG_DETAIL, [$blog->slug]) }}">
                                <h3 class="title">
                                    {{ $blog->title }}
                                </h3>
                            </a>
                            <div class="button-area">
                                <a href="{{ route(BLOG_DETAIL, [$blog->slug]) }}" class="rts-btn btn-primary radious-sm with-icon">
                                    <div class="btn-text">
                                        Xem thêm
                                    </div>
                                    <div class="arrow-icon">
                                        <i class="fa-solid fa-circle-plus"></i>
                                    </div>
                                    <div class="arrow-icon">
                                        <i class="fa-solid fa-circle-plus"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- single blog area end -->
                </div>
                @endforeach
                
            </div>
            @if($blogs->hasPages())
                {{ $blogs->links('vendor.pagination.paginate') }}
            @endif
            
        </div>
    </div>
@endsection