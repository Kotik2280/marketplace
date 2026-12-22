<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Moder extends Authenticatable
{
    protected $fillable = ["name", "password"];

    public function reports() {
        return $this->hasMany(Order::class, "moder_id");
    }
}
