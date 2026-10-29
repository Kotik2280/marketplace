<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickUpPoint extends Model
{
    protected $fillable = ["address", "city"];

    public function products() {
        return $this->hasMany(Product::class, "pick_up_point_id");
    }
}
