<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kart extends Model
{

    protected $fillable = ['user_id', 'status'];
    public function items()
    {
        return $this->hasMany(KartItems::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
