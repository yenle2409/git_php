@section('vendor-style')
	<style type="text/css">
	    .pagination {
	        justify-content: center !important;
	    }

	    ul.pagination li a {
	        font-size: 0.8rem !important;
	    }

	    .pagination .page-item {
	        background-color: #2a3132 !important;
	    }

	    .pagination .page-item .page-link {
	        background-color: #2a3132 !important;
	    }

	    .pagination .page-item.active .page-link {
	        background-color: #68C6D9 !important;
	    }
	</style>
@endsection

@if ($paginator->total() > 0)
<div class="card-footer footer-category clearfix pagination-sm m-0 float-right d-flex justify-content-end">
    <!-- Pagination -->
    <ul class="pagination">
        <!-- Previous Page Link -->
        @if (!$paginator->onFirstPage())
            <!-- <li class="paginate_button page-item previous disabled">
                <a href="javascript:;" class="page-link">前へ</a>
            </li> -->
        
            <li class="paginate_button page-item previous">
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link">前へ</a>
            </li>
        @endif

        <!-- Pagination Elements -->
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                    <li class="paginate_button page-item disabled"><a href="javascript:;" class="page-link">{{ $element }}</a></li>
             @endif

            <!-- Array Of Links -->
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="paginate_button page-item active"><a href="javascript:;" class="page-link">{{ $page }}</a></li>
                     @else
                        <li class="paginate_button page-item"><a href="{{ $url }}" class="page-link">{{ $page }}</a></li>
                     @endif
                 @endforeach
            @endif
        @endforeach

        <!-- Next Page Link -->
        @if ($paginator->hasMorePages())
            <li class="paginate_button page-item next">
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link">次へ</a>
            </li>
        
            <!-- <li class="paginate_button page-item next disabled">
                <a href="javascript:;" class="page-link">次へ</a>
            </li> -->
        @endif
    </ul>
    <!-- Pagination -->
</div>
@endif