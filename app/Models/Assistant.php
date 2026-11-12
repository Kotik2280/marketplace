<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assistant extends Model
{
    protected $fillable = ["name", "password", "pick_up_point_id"];

    public function pickUpPoint() {
        return $this->belongsTo(PickUpPoint::class, "pick_up_point_id");
    }

    public function orders() {
        return $this->hasMany(Order::class, "pick_up_point_id", "pick_up_point_id");
    }
}
