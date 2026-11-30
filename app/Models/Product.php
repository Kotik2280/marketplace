<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

use Bavix\Wallet\Interfaces\ProductInterface;
use Bavix\Wallet\Interfaces\Customer;
use Bavix\Wallet\Traits\HasWallet;

class Product extends Model
{
    use HasWallet;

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

    public function getAmountProduct(Customer $customer): int|string
    {
        return $this->price;
    }

    public function getMetaProduct(): ?array
    {
        return [
            'name' => $this->name,
            'description' => 'Purchase of Product #' . $this->id,
        ];
    }
}
