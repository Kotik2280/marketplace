<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = ["name", "description", "price", "user_id", "pick_up_point_id", "sending_address", "image_path"];

    function user() {
        return $this->belongsTo(User::class, "user_id");
    }

    function pickUpPoint() {
        return $this->belongsTo(PickUpPoint::class, "pick_up_point_id");
    }

    function order() {
        return $this->hasOne(Order::class, "product_id");
    }
}
