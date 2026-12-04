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

        $offers = Order::where(["status" => "wait for delivier"])
            ->orWhere(["status" => "wait for delivier return"])
            ->get();

        return $this->renderView("delivierPanel", ["delivier" => $delivier, "offers" => $offers]);
    }

    public function takeOrder(Request $request) {
        $id = $request->input("id");
        $delivier = $request->user("delivier");

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route("delivierPanel")->withErrors(["Такого заказа не существует"]);
        }
        if ($order->status !== "wait for delivier") {
            return redirect()->route("delivierPanel")->withErrors(["Заказ не ожидает доставщика"]);
        }

        $order->update([
            "delivier_id" => $delivier->id,
            "status" => "in transit"
        ]);

        return redirect()->route("delivierPanel");
    }

    public function takeReturnOrder(Request $request) {
        $id = $request->input("id");
        $delivier = $request->user("delivier");

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route("delivierPanel")->withErrors(["Такого заказа не существует"]);
        }
        if ($order->status !== "wait for delivier return") {
            return redirect()->route("delivierPanel")->withErrors(["Заказ не ожидает доставщика"]);
        }

        $order->update([
            "delivier_id" => $delivier->id,
            "status" => "in transit return"
        ]);

        return redirect()->route("delivierPanel");
    }

    public function cancellOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route("delivierPanel")->withErrors(["Такого заказа не существует"]);
        }
        if ($order->status !== "in transit" && $order->status !== "in transit return") {
            return redirect()->route("delivierPanel")->withErrors(["Этот заказ не находится в пути"]);
        }

        if ($order->status === "in transit") {
            $order->update([
                "delivier_id" => null,
                "status" => "wait for delivier"
            ]);
        }
        else if ($order->status === "in transit return") {
            $order->update([
                "delivier_id" => null,
                "status" => "wait for delivier return"
            ]);
        }

        return redirect()->route("delivierPanel");
    }

    public function deliveredOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route("delivierPanel")->withErrors(["Такого заказа не существует"]);
        }
        if ($order->status !== "in transit") {
            return redirect()->route("delivierPanel")->withErrors(["Этот заказ не находится в пути"]);
        }

        $order->update([
            "delivier_id" => null,
            "status" => "delivered to pickup"
        ]);

        return redirect()->route("delivierPanel");
    }

    public function deliveredReturnOrder(Request $request) {
        $id = $request->input("id");

        $delivier = $request->user("delivier");

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route("delivierPanel")->withErrors(["Такого заказа не существует"]);
        }
        if ($order->status !== "in transit return") {
            return redirect()->route("delivierPanel")->withErrors(["Этот заказ не находится в пути"]);
        }

        $order->update([
            "delivier_id" => null,
            "status" => "delivered to seller"
        ]);

        return redirect()->route("delivierPanel");
    }
}
