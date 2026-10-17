<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Product;

class User extends Authenticatable
{
    protected $fillable = ["name", "password"];

    function product() {
        return $this->hasMany(Product::class, "user_id");
    }
}
