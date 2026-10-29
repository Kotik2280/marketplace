<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Product;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use hasRoles;
    protected $fillable = ["name", "password", "role"];

    function products() {
        return $this->hasMany(Product::class, "user_id");
    }
}
