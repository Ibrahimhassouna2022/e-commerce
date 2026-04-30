<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
   use HasFactory;

    protected  $fillable =[
        'name',
        'content',
        'image',
        'price',
        'sale_price',
        'quantity',
        'user_id',
        'category_id'
        ];

   public function user() {
        return $this->belongsTo(User::class)->withDefault();
      }

    public function category() {
        return $this->belongsTo(Category::class)->withDefault();
      }
      
      public function reviews() {
        return $this->hasMany(Review::class);
        }     
      public function carts() {
      return $this->hasMany(Cart::class);
      }
      
    public function order_items() {
        return $this->hasMany(Order_Item::class);
    }

    public function promoCodes() {
     return $this->hasMany(PromoCode::class);   
    }   
}
