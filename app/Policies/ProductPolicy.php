<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class ProductPolicy
{
    public function update(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }
    public function delete(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }
    public function send(User $user, Product $product) {
        return $user->id === $product->user_id && $product->order && $product->order->status === "preparing";
    }
    public function return(User $user, Product $product) {
        return $user->id === $product->user_id && $product->order && $product->order->status === "rejected";
    }
    public function buy(User $user, Product $product) {
        return $user->id !== $product->user_id;
    }
    public function relist(User $user, Product $product) {
        return $user->id === $product->user_id && $product->order && $product->order->status === "delivered to seller";
    }
}
