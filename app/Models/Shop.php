<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    //
    public function managers()
    {
        return $this->hasOne(Manager::class);
    }
}
