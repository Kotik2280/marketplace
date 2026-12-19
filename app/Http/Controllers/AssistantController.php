<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;

class AssistantController extends Controller
{
    protected $viewPath = "assistant/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function assistantPanel(Request $request) {
        $assistant = $request->user("assistant");

        return $this->renderView("assistantPanel", ["assistant" => $assistant]);
    }

    public function acceptOrder(Request $request) {
        $id = $request->input("id");

        $order = Order::find($id);

        $assistant = $request->user("assistant");

        if (!$order) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Заказ не найден"]);
        }
        
        if ($assistant->cannot("accept", $order)) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Не удалось принять товар"]);
        }

        $order->update([
            "status" => "ready for pickup"
        ]);

        return redirect()->route("assistantPanel", ["assistant" => $assistant]);
    }

    public function denyOrder(Request $request) {
        $id = $request->input("id");

        $order = Order::find($id);

        $assistant = $request->user("assistant");

        if (!$order) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Заказ не найден"]);
        }

        if ($assistant->cannot("deny", $order)) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Не удалось отклонить товар"]);
        }

        $order->update([
            "status" => "rejected"
        ]);

        return redirect()->route("assistantPanel", ["assistant" => $assistant]);
    }

    public function returnDoing(Request $request) {
        $id = $request->input("id");

        $order = Order::find($id);

        $assistant = $request->user("assistant");

        if (!$order) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Заказ не найден"]);
        }

        if ($assistant->cannot("returnDoing", $order)) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Не удалось отменить действие с товаром"]);
        }

        $order->update([
            "status" => "delivered to pickup"
        ]);

        return redirect()->route("assistantPanel", ["assistant" => $assistant]);
    }

    public function issueOrder(Request $request) {
        $id = $request->input("id");

        $order = Order::find($id);

        $assistant = $request->user("assistant");

        if (!$order) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Заказ не найден"]);
        }

        if ($assistant->cannot("issue", $order)) {
            return redirect()->route("assistantPanel", ["assistant" => $assistant])->withErrors(["Не удалось выдать товар"]);
        }

        $order->update([
            "status" => "issued",
            "pick_up_point_id" => null
        ]);

        return redirect()->route("assistantPanel", ["assistant" => $assistant]);
    }
}
