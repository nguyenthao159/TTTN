<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'product';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'price_buy',
        'price_sale',
        'thumbnail',
        'description',
        'content',
        'qty',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'price_buy' => 'float',
        'price_sale' => 'float',
        'qty' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
public function ratings()
{
    return $this->hasMany(Rating::class, 'product_id')->where('is_approved', 1)->whereNull('deleted_at');
}

    

    public function getAverageRatingAttribute()
    {
        return $this->ratings()->where('is_approved', true)->avg('rating') ?? 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->ratings()->where('is_approved', true)->count();
    }

    public function getRelatedProducts($limit = 4)
    {
        return static::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->where('status', 1)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function getRecommendedProducts($limit = 4)
    {
        $relatedProductIds = DB::table('ratings')
            ->select('product_id')
            ->whereIn('user_id', function ($query) {
                $query->select('user_id')
                    ->from('ratings')
                    ->where('product_id', $this->id);
            })
            ->where('product_id', '!=', $this->id)
            ->groupBy('product_id')
            ->orderByRaw('COUNT(*) DESC')
            ->limit($limit)
            ->pluck('product_id');

        if ($relatedProductIds->isEmpty()) {
            return static::where('category_id', $this->category_id)
                ->where('id', '!=', $this->id)
                ->where('status', 1)
                ->withAvg('rating', 'rating')
                ->orderByDesc('rating_avg_rating')
                ->limit($limit)
                ->get();
        }

        return static::whereIn('id', $relatedProductIds)->get();
    }

    public function getBestSellingRelated($limit = 4)
    {
        return static::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->where('status', 1)
            ->withCount(['orderDetails as sales_count' => function ($query) {
                $query->whereHas('order', function ($q) {
                    $q->where('status', 'completed');
                });
            }])
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get();
    }
}
