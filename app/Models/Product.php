<?php

namespace App\Models;

use App\Traits\Trans;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

class Product extends Model
{
    use HasFactory ,SoftDeletes,Trans;

    protected $fillable = [
        'name',
        'content',
        'image',
        'price',
        'sale_price',
        'quantity',
        'user_id',
        'category_id',
    ];

    protected $casts = [
        'name' => 'array',
        'content' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function order_items()
    {
        return $this->hasMany(Order_Item::class);
    }

    public function promoCodes()
    {
        return $this->hasMany(PromoCode::class);
    }

    #[Override]
    protected static function booted()
    {
        static::addGlobalScope('quantity', function ($q) {
            $q->where('quantity', '>', 0);

        });

    }
}
