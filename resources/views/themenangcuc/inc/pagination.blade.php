@if ($paginator->hasPages())
    <div class="pre-pagination mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-lg justify-content-center">
                @if ($paginator->onFirstPage())
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                            <span aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" style="transform:rotate(180deg)"><path d="M12.5625 5.24902L19.3125 11.999L12.5625 18.749M18.375 11.999H4.6875" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </span>
                            <span class="sr-only">Trước</span>
                        </a>
                    </li>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><a class="page-link"><span aria-hidden="true">{{ $element }}</span></a></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span aria-current="page"
                                        class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" type="button" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12.5625 5.24902L19.3125 11.999L12.5625 18.749M18.375 11.999H4.6875" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span class="sr-only">Tiếp</span>
                        </a>
                    </li>
                @else
                @endif
            </ul>
        </nav>
    </div>
@endif
