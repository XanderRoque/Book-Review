<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class ReviewModel extends Model
{
    use HasFactory;

    protected $fillable = ['review', 'rating'];

    public function book()
    {
        return $this->belongsTo(BookModel::class, 'book_id');
    }

    #[Override]
    protected static function booted()
    {
        static::updated(fn (ReviewModel $review) => cache()->forget('book:'.$review->book_id));
        static::deleted(fn (ReviewModel $review) => cache()->forget('book:'.$review->book_id));
        static::created(fn (ReviewModel $review) => cache()->forget('book:'.$review->book_id));
    }
}
