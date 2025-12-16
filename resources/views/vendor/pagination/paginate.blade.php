@if ($paginator->hasPages())
    <div class="row mt--50">
        <div class="col-lg-12">
            <div class="pagination-area-main-wrappper">
                <ul>
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        {{-- <li><button disabled><i class="fa-regular fa-chevrons-left"></i></button></li> --}}
                    @else
                        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev"><button><i class="fa-regular fa-chevrons-left"></i></button></a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li><button disabled>{{ $element }}</button></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li><button class="active">{{ sprintf("%02d", $page) }}</button></li>
                                @else
                                    <li><a href="{{ $url }}"><button>{{ sprintf("%02d", $page) }}</button></a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next"><button><i class="fa-regular fa-chevrons-right"></i></button></a></li>
                    @else
                        {{-- <li><button disabled><i class="fa-regular fa-chevrons-right"></i></button></li> --}}
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endif