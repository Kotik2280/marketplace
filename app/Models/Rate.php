<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    protected $fillable = ["title", "description", "rate", "user_id", "order_id", "receiver_id"];

    public function user() {
        return $this->belongsTo(User::class, "user_id");
    }

    public function order() {
        return $this->belongsTo(Order::class, "order_id");
    }

    public function receiver() {
        return $this->belongsTo(User::class, "receiver_id");
    }
}
