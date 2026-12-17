<?php

namespace App\Http\Controllers;

use App\Models\BookModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = trim($request->input('title', ''));
        $filter = $request->input('filter', '');

        $books = BookModel::query()
            ->withCount('reviews as total_reviews_count')
            ->withAvg('reviews as overall_avg_rating', 'rating')
            ->when($title, fn ($query) => $query->title($title));

        $books = match ($filter) {
            'popular_last_month' => $books->popularLastMonth(),

            'popular_last_6months' => $books->popularLast6Months(),

            'highest_rated_last_month' => $books->highestRatedLastMonth(),

            'highest_rated_last_6months' => $books->highestRatedLast6Months(),

            default => $books->latest(),
        };

        $books = $books->get();

        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(BookModel $book)
    {

        $book = BookModel::query()
            ->with([
                'reviews' => fn ($query) => $query->latest(),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->findOrFail($book->getKey());

        return view('books.show', compact('book'));

        // $bookId = $book->getKey();

        // $cacheKey = 'book:show:'.$bookId;

        // $book = Cache::remember(
        //     $cacheKey,
        //     3600,
        //     fn () => BookModel::query()
        //         ->with([
        //             'reviews' => fn ($query) => $query->latest(),
        //         ])
        //         ->withAvg('reviews', 'rating')
        //         ->withCount('reviews')
        //         ->findOrFail($bookId)
        // );

        // return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
