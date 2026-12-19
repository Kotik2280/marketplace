<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Assistant;

class Order extends Model
{
    protected $fillable = ["from_user_id", "to_user_id", "product_id", "delivier_id", "pick_up_point_id", "status"];

    function product() {
        return $this->belongsTo(Product::class, "product_id");
    }

    function seller() {
        return $this->belongsTo(User::class, "from_user_id");
    }

    function buyer() {
        return $this->belongsTo(User::class, "to_user_id");
    }

    function assistant() {
        return $this->belongsTo(Assistant::class, "pick_up_point_id", "pick_up_point_id");
    }

    function rate() {
        return $this->hasOne(Rate::class, "order_id");
    }
}
