<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class PromoCode extends Model
{
     use HasFactory;
    protected  $fillable =[
        'code',
        'perecentage',
        'expire-date',
        'product_id',
        ];
    
    public function product() {
     return $this->belongsTo(Product::class)->withDefault();   
    }

}
