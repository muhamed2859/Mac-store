<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name' , 'slug' , 'price' , 'sale' , 'count' , 'category_id'];


public function category(){

return $this->belongsTo(category::class);
}

public function img(){
return $this->hasMany(img::class);
}

}
