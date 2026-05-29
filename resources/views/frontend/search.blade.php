@extends('layouts.frontend')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="fw-bold mb-0">
            Recent searches
        </h4>

        @if(count($recentSearches) > 0)

            <a href="{{ route('search.clear') }}"
               class="text-success text-decoration-none fw-semibold">

                clear

            </a>

        @endif

    </div>

    <div class="recent-search-tags mb-4">

        @forelse($recentSearches as $item)

        <a href="javascript:void(0)"
        class="recent-search-tag recent-search-item"
        data-search="{{ $item }}">

            {{ $item }}

        </a>

        @empty

            <span class="text-muted">
                No recent searches
            </span>

        @endforelse

    </div>

    <div id="searchSuggestions"
         class="search-results-wrap">

    </div>

</div>

@endsection