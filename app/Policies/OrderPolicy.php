<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Assistant;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    public function accept(Assistant $assistant, Order $order) : bool {
        return $order->assistant->id === $assistant->id;
    }
    public function deny(Assistant $assistant, Order $order) : bool {
        return $order->assistant->id === $assistant->id;
    }
    public function returnDoing(Assistant $assistant, Order $order) : bool {
        return $order->assistant->id === $assistant->id;
    }
    public function issue(Assistant $assistant, Order $order) : bool {
        return $order->assistant->id === $assistant->id;
    }
}
