<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartItems extends Model
{

    protected $fillable = ['kart_id', 'produk_id', 'quantity', 'price', 'selected_modifiers'];
    protected $casts = [
        'selected_modifiers' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function kart()
    {
        return $this->belongsTo(Kart::class);
    }
}
