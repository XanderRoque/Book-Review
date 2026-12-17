@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="mb-2 text-3xl font-bold tracking-tight text-gray-900">
            Discover Books
        </h1>

        <p class="text-sm text-gray-500">
            Explore books, discover popular reads, and share your reviews.
        </p>
    </div>

    {{-- Search and Clear --}}
    <form method="GET" action="{{ route('books.index') }}" class="mb-6 flex flex-wrap items-center gap-3">

        <input type="text" name="title" placeholder="Search by book title..." value="{{ request('title') }}"
            class="input h-11 min-w-0 flex-1" />

        <input type="hidden" name="filter" value="{{ request('filter') }}" />

        <button type="submit"
            class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.35-4.35" />
            </svg>
            Search
        </button>

        <a href="{{ route('books.index') }}"
            class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Clear
        </a>
    </form>

    {{-- Book Filters --}}
    @php
        $filters = [
            '' => 'Latest',
            'popular_last_month' => 'Popular Last Month',
            'popular_last_6months' => 'Popular Last 6 Months',
            'highest_rated_last_month' => 'Highest Rated Last Month',
            'highest_rated_last_6months' => 'Highest Rated Last 6 Months',
        ];
    @endphp

    <div class="mb-6">
        <h2 class="mb-3 text-sm font-semibold text-gray-700">
            Browse by
        </h2>

        <div class="flex flex-wrap gap-2">
            @foreach ($filters as $key => $filter)
                <a href="{{ route('books.index', [...request()->query(), 'filter' => $key]) }}"
                    @class([
                        'rounded-full px-4 py-2 text-sm font-medium transition',
                        'bg-blue-600 text-white shadow-sm' => request('filter', '') === $key,
                        'bg-gray-100 text-gray-600 hover:bg-gray-200' =>
                            request('filter', '') !== $key,
                    ])>
                    {{ $filter }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Books List --}}
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-900">
            Available Books
        </h2>
    </div>

    <ul>
        @forelse ($books as $book)
            <li class="mb-4">
                <div
                    class="book-item rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md">

                    <div class="flex flex-wrap items-center justify-between gap-4">

                        {{-- Book Details --}}
                        <div class="min-w-0 grow">
                            <a href="{{ route('books.show', $book) }}"
                                class="book-title text-lg font-semibold text-gray-900 transition hover:text-blue-600">
                                {{ $book->title }}
                            </a>

                            <p class="book-author mt-1 text-sm text-gray-500">
                                by {{ $book->author }}
                            </p>
                        </div>

                        {{-- Book Rating --}}
                        <div class="shrink-0 sm:text-right">
                            <div class="book-rating">
                                <x-star-rating-component :rating="$book->overall_avg_rating" />
                            </div>

                            <div class="book-review-count mt-1 text-xs text-gray-500">
                                {{ $book->total_reviews_count }}
                                {{ Str::plural('review', $book->total_reviews_count) }}
                            </div>
                        </div>

                    </div>
                </div>
            </li>
        @empty

            {{-- Empty State --}}
            <li>
                <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center">

                    <div class="mb-3 flex justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="text-gray-400">
                            <path d="M12 7v14" />
                            <path d="M3 18V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v13" />
                            <path d="M3 18a3 3 0 0 0 3 3h15" />
                            <path d="M3 18a3 3 0 0 1 3-3h15" />
                        </svg>
                    </div>

                    <p class="mb-2 text-lg font-semibold text-gray-800">
                        No books found
                    </p>

                    <p class="mb-4 text-sm text-gray-500">
                        Try changing your search criteria or filters.
                    </p>

                    <a href="{{ route('books.index') }}"
                        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Reset Search
                    </a>

                </div>
            </li>
        @endforelse
    </ul>
@endsection
