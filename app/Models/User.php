<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Product;
use App\Models\Report;
use Spatie\Permission\Traits\HasRoles;

use Bavix\Wallet\Interfaces\Wallet;
use Bavix\Wallet\Interfaces\WalletFloat;
use Bavix\Wallet\Interfaces\Customer;
use Bavix\Wallet\Traits\HasWalletFloat;
use Bavix\Wallet\Traits\CanPay;

use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable implements Wallet, WalletFloat, Customer
{
    use HasWalletFloat, CanPay;

    protected $fillable = ["name", "password", "pick_up_point_id"];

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

    function rates() {
        return $this->hasMany(Rate::class, "user_id");
    }

    function receivedRates() {
        return $this->hasMany(Rate::class, "receiver_id");
    }

    protected function isBanned(): Attribute
    {
        return Attribute::make(
            get: fn () => Report::where(["to_id" => $this->id, "status" => "accepted"])->exists()
        );
    }
}
