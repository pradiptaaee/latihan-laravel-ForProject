<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name','brand_id', 'category_id', 'price', 'stock', 'image'];

    public function brand(){
        return $this->belongsTo(Brands::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
