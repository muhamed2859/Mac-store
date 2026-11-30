<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class img extends Model
{
   protected $fillable = ['imgName' , 'product_id'];

   public function product(){
    return $this->belongsTo(Product::class);
   }
}
