<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryProduk extends Model
{

    protected $fillable = ['name'];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
