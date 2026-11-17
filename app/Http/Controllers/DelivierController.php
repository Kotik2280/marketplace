<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;

class DelivierController extends Controller
{
    protected $viewPath = "delivier/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function delivierPanel(Request $request) {
        $delivier = $request->user("delivier");

        $offers = Order::where(["status" => "wait for delivier"])->get();

        return $this->renderView("delivierPanel", ["delivier" => $delivier, "offers" => $offers]);
    }
}
