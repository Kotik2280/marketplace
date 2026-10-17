<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = ["name", "description", "price", "user_id"];

    function user() {
        return $this->belongsTo(User::class, "user_id");
    }
}
