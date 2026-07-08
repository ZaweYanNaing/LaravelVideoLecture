<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manager extends Model
{
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }   
}
