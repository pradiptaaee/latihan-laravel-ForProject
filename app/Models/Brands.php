<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Brands extends Model
{
    use HasFactory;

    protected $table = 'brands';
    protected $fillable = ['name'];

    public function product(){
        return $this->hasMany(Product::class);
    }
}
