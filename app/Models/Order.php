<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
   use HasFactory;
  
    protected $fillable=[
        'user_id',
        'total',
        'status',
    ];

     public function order_items() {
        return $this->hasMany(Order_Item::class);
    }
   public function user() {
     return $this->belongsTo(User::class)->withDefault();   
    }

    public function payments() {
     return $this->hasMany(Payment::class);   
    }
   
}
