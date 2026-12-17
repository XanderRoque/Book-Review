@extends('layouts.app')

@section('content')
    {{-- Back Navigation --}}
    <div class="mb-4">
        <a href="{{ route('books.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">
            &larr; Back to Books List
        </a>
    </div>

    {{-- Navigation Separator --}}
    <div class="mb-6 border-t border-gray-200"></div>

    {{-- Book Information --}}
    <div class="book-info mb-8">
        <div class="book-author mb-2 text-lg font-semibold">
            by {{ $book->author }}
        </div>

        <div class="book-rating flex items-center">
            <div class="mr-2">
                <x-star-rating-component :rating="$book->reviews_avg_rating" />
            </div>

            <span class="book-review-count">
                {{ $book->reviews_count }}
                {{ Str::plural('review', $book->reviews_count) }}
            </span>
        </div>

        {{-- Add Review --}}
        <div class="mt-4">
            <a href="{{ route('books.reviews.create', $book) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span class="text-lg leading-none">+</span>
                Add a Review
            </a>
        </div>
    </div>

    {{-- Reviews Section --}}
    <div>
        <h2 class="mb-4 text-xl font-semibold text-gray-900">
            Reviews
        </h2>

        <ul>
            @forelse ($book->reviews as $review)
                <li class="book-item mb-4">
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <div class="font-semibold">
                                <x-star-rating-component :rating="$review->rating" />
                            </div>

                            <div class="book-review-count">
                                {{ $review->created_at->format('M j, Y') }}
                            </div>
                        </div>

                        <p class="text-gray-700">
                            {{ $review->review }}
                        </p>
                    </div>
                </li>
            @empty
                <li>
                    <div class="empty-book-item">
                        <p class="empty-text text-lg font-semibold">
                            No reviews yet
                        </p>
                    </div>
                </li>
            @endforelse
        </ul>
    </div>
@endsection
