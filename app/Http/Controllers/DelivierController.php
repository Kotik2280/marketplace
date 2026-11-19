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

    public function acceptOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        $order->update([
            "delivier_id" => $delivier->id,
            "status" => "in transit"
        ]);

        return redirect()->route("delivierPanel");
    }

    public function returnOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        $order->update([
            "delivier_id" => null,
            "status" => "wait for delivier"
        ]);

        return redirect()->route("delivierPanel");
    }

    public function deliveredOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        $order->update([
            "status" => "delivered to pickup"
        ]);

        return redirect()->route("delivierPanel");
    }
}
