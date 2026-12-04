<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

use Bavix\Wallet\Interfaces\ProductInterface;
use Bavix\Wallet\Interfaces\Customer;
use Bavix\Wallet\Traits\HasWallet;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model implements ProductInterface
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

    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format($this->price / 100, 2, '.', ' ')
            
            // set: fn (string|int|float|null $value) => $value !== null 
            //     ? (int) round((float) str_replace(',', '.', (string) $value) * 100) 
            //     : null,
        );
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
