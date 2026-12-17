@extends('layouts.app')

@section('content')
    {{-- Page Heading --}}
    <div class="mb-6">
        <h1 class="mb-2 text-2xl font-semibold text-gray-900">
            Write a Review
        </h1>

        <p class="text-sm text-gray-500">
            Share your thoughts and rate
            <span class="font-medium text-gray-700">{{ $book->title }}</span>.
        </p>
    </div>

    {{-- Review Form --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form method="POST" action="{{ route('books.reviews.store', $book) }}">
            @csrf

            {{-- Review --}}
            <div class="mb-5">
                <label for="review" class="mb-2 block text-sm font-medium text-gray-700">
                    Your Review
                </label>

                <textarea name="review" id="review" rows="5" required placeholder="Write your thoughts about this book..."
                    class="input w-full">{{ old('review') }}</textarea>

                @error('review')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Rating --}}
            <div class="mb-6">
                <label for="rating" class="mb-2 block text-sm font-medium text-gray-700">
                    Your Rating
                </label>

                <select name="rating" id="rating" class="input w-full" required>
                    <option value="">Select a Rating</option>

                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected(old('rating') == $i)>
                            {{ $i }} {{ Str::plural('Star', $i) }}
                        </option>
                    @endfor
                </select>

                @error('rating')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Submit Review
                </button>

                <a href="{{ route('books.show', $book) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
