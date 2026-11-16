<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Models\Order;

class Delivier extends Authenticatable
{
    protected $fillable = ["name", "password"];

    function orders() {
        return $this->hasMany(Order::class, "delivier_id");
    }
}
