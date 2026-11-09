<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Product;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    protected $fillable = ["name", "password", "role", "pick_up_point_id"];

    function products() {
        return $this->hasMany(Product::class, "user_id");
    }

    function buyOrders() {
        return $this->hasMany(Order::class, "to_user_id");
    }

    function sellOrders() {
        return $this->hasMany(Order::class, "from_user_id");
    }

    function pickUpPoint() {
        return $this->belongsTo(PickUpPoint::class, "pick_up_point_id");
    }
}
