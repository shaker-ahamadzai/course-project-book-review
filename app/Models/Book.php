<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'author'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeTitle(Builder $query, string $title)
    {
        return $query->where('title', 'LIKE', "%" . $title . "%");
    }

    public function scopeWithReviewsCount(Builder $query, $from = null, $to = null)
    {
        $query->withCount(['reviews' => fn(Builder $q) => $this->rangeFilterQuery($q, $from, $to)]);
    }

    public function scopePopular(Builder $query, $from = null, $to = null)
    {
        return $query->withReviewsCount()->orderBy('reviews_count', 'desc');
    }

    public function scopeMinReview(Builder $query, int $minRating)
    {
        return $query->having('reviews_count', '>=', $minRating);
    }

    public function scopeWithAverageRating(Builder $query, $from = null, $to = null)
    {
        return $query->withAvg(['reviews' => fn(Builder $q) => $this->rangeFilterQuery($q, $from, $to)], 'rating');
    }

    public function scopeHighestRated(Builder $query, $from = null, $to = null)
    {
        return $query->withAverageRating()->orderBy('reviews_avg_rating', 'desc');
    }

    private function rangeFilterQuery(Builder $q, $from = null, $to = null)
    {
        if ($from && !$to) {
            $q->where('created_at', '>=', $from);
        } elseif (!$from && $to) {
            $q->where('created_at', '<=', $to);
        } elseif ($from && $to) {
            $q->whereBetween('created_at', [$from, $to]);
        }
    }

    public function scopePopularLastMonth(Builder $query)
    {
        return $query->popular(now()->subMonth(), now())->highestRated(now()->subMonth(), now())->minReview(2);
    }

    public function scopePopularLast6Months(Builder $query)
    {
        return $query->popular(now()->subMonths(6), now())->highestRated(now()->subMonths(6), now())->minReview(5);
    }

    public function scopeHighestRatedLastMonth(Builder $query)
    {
        return $query->highestRated(now()->subMonth(), now())->popular(now()->subMonth(), now())->minReview(2);
    }
    public function scopeHighestRatedLast6Months(Builder $query)
    {
        return $query->highestRated(now()->subMonths(6), now())->popular(now()->subMonths(6), now())->minReview(5);
    }
}
