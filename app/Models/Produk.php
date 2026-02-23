<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{

    protected $fillable = ['category_produk_id', 'name', 'description', 'price', 'stock', 'image', 'is_active'];
    public function category()
    {
        return $this->belongsTo(CategoryProduk::class, 'category_produk_id');
    }

    public function modifiers()
    {
        return $this->belongsToMany(Modifier::class, 'product_modifiers');
    }
}
