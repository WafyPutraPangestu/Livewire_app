<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modifier extends Model
{

    protected $fillable = ['name', 'type', 'price'];
    public function produks()
    {
        return $this->belongsToMany(Produk::class, 'product_modifiers');
    }
}
