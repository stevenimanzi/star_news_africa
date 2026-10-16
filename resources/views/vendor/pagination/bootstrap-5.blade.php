@if ($paginator->hasPages())
    <nav class="w-100 d-flex align-items-center justify-content-between flex-wrap gap-4 my-4 py-3 border-top" role="navigation" aria-label="Pagination Navigation">
        {{-- Mobile compact pagination (Previous / Next) --}}
        <div class="d-flex justify-content-between flex-fill d-sm-none align-items-center gap-3 w-100">
            <span class="small text-muted">
                {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} / {{ $paginator->total() }}
            </span>
            <ul class="pagination pagination-sm mb-0">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a>
                    </li>
                @endif

                {{-- Current page indicator --}}
                <li class="page-item active" aria-current="page">
                    <span class="page-link">{{ $paginator->currentPage() }}</span>
                </li>

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&raquo;</span>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Desktop & Tablet pagination --}}
        <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between flex-wrap gap-4 w-100">
            <div class="small text-muted py-1 me-auto" style="font-size: 0.9rem; letter-spacing: 0.2px;">
                {!! __('Showing') !!}
                <span class="fw-bold text-dark">{{ $paginator->firstItem() }}</span>
                {!! __('to') !!}
                <span class="fw-bold text-dark">{{ $paginator->lastItem() }}</span>
                {!! __('of') !!}
                <span class="fw-bold text-dark">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            </div>

            <div class="ms-auto ps-3">
                <ul class="pagination mb-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link px-3" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link px-3" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true"><span class="page-link px-3">{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page"><span class="page-link px-3 fw-bold">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link px-3" href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link px-3" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span class="page-link px-3" aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif
