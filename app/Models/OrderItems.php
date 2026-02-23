<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    protected $guarded = [];

    protected $casts = [
        'selected_modifiers' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
