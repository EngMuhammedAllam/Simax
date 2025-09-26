<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = "products" ;
    protected $guarded = [] ;

    public function category(){
        return $this->belongsTo(Catergory::class , 'category_id');
    }

    public function images(){
        return $this->hasMany(ImageProduct::class , 'product_id');
    }

}
