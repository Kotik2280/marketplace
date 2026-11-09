<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Order extends Model
{
    protected $fillable = ["from_user_id", "to_user_id", "product_id", "pick_up_point_id", "status"];

    function product() {
        return $this->belongsTo(Product::class, "product_id");
    }
}
