<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\PickUpPoint;
use App\Models\User;
use App\Models\Rate;
use App\Models\Order;
use App\Models\Report;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    protected $viewPath = "product/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    function selectPickUpPoint(Request $request) {
        $pickUpPointId = $request->input("pickUpPoint");
        
        $user = Auth::user();

        if ($pickUpPointId === "none") {
            $user->pick_up_point_id = null;
        }
        else {
            $pickUpPoint = PickUpPoint::find($pickUpPointId);
            $user->pick_up_point_id = $pickUpPoint->id; 
        }

        $user->save();

        return back();
    }

    function sendProduct(Request $request) {
        $id = $request->input("id");

        $product = Product::find($id);

        if (!$product)
            return redirect()->route("main")->withErrors(["Продукта не существует"]);

        
        if (!$product->order)
            return redirect()->route("main")->withErrors(["Продукт ещё не был заказан"]);

        
        $product->order->update(["status" => "wait for delivier"]);

        return redirect()->route("main");
    }

    function returnProduct(Request $request) {
        $id = $request->input("id");

        $product = Product::find($id);

        if (!$id) {
            return redirect()->route("main")->withErrors(["ID продукта не указан"]);
        }

        if (!$product)
            return redirect()->route("main")->withErrors(["Продукта не существует"]);

        
        if (!$product->order)
            return redirect()->route("main")->withErrors(["Покупатель ещё не отказался от продукта"]);

        
        $product->order->update(["status" => "wait for delivier return"]);

        return redirect()->route("main");
    }

    function relistProduct(Request $request) {
        $id = $request->input("id");

        $product = Product::find($id);

        $user = Auth::user();

        if (!$id) {
            return redirect()->route("main")->withErrors(["ID продукта не указан"]);
        }
        if (!$product)
            return redirect()->route("main")->withErrors(["Продукта не существует"]);
        if (!$product->order)
            return redirect()->route("main")->withErrors(["Продукт уже доступен для покупки"]);

        if ($user->cannot("relist", $product)) {
            return redirect()->route("main")->withErrors(["Вы не можете выставить на продажу этот товар"]);
        }

        $buyer = $product->order->buyer;

        if (!$buyer)
            return redirect()->route("main")->withErrors(["Покупатель не привязан к заказу"]);

        if (!$buyer->refund($product)) {
            return redirect()->route("main")->withErrors(["Ошибка повторной продажи"]);
        }

        $product->order->delete();

        return redirect()->route("main");
    }

    function profile($id) {
        $user = User::find($id);

        if ($user === null) {
            redirect()->route("main");
        }

        $isCurrentUser = Auth::user()->id === $user->id;

        if ($isCurrentUser) {
            $pickUpPoints = PickUpPoint::all();

            $selectedPickUpPointId = $user->pickUpPoint?->id;

            return $this->renderView("selfProfile", ["user" => $user, "isCurrentUser" => $isCurrentUser, "pickUpPoints" => $pickUpPoints, "selectedPickUpPointId" => $selectedPickUpPointId]);
        }
        

        return $this->renderView("profile", ["user" => $user]);
    }

    function rate(Request $request) {
        $order_id = $request->input("order_id");

        $user = Auth::user();

        $receiver_id = $request->input("receiver_id");

        return $this->renderView("createRate", ["order_id" => $order_id, "user_id" => $user->id, "receiver_id" => $receiver_id]);
    }

    function ratePost(Request $request) {
        $validated = $request->validate([
            "order_id" => "required",
            "title" => "required|string|max:255",
            "description" => "string|max:1000",
            "rate" => "required|integer|min:1|max:5",
        ], [
            "order_id.required" => "ID заказа обязателен",
            "title.required" => "Заголовок обязателен",
            "title.string" => "Заголовок должен быть строкой",
            "title.max" => "Заголовок не должен превышать 255 символов",
            "description.string" => "Описание должно быть строкой",
            "description.max" => "Описание не должно превышать 1000 символов",
            "rate.required" => "Рейтинг обязателен",
            "rate.integer" => "Рейтинг должен быть числом",
            "rate.min" => "Рейтинг должен быть не меньше 1",
            "rate.max" => "Рейтинг должен быть не больше 5",
        ]);

        $order_id = $request->input("order_id");
        $receiver_id = $request->input("receiver_id");

        $order = Order::find($order_id);

        if ($order->rate) {
            return redirect()->route("main")->withErrors(["Вы уже оставили отзыв для этого заказа"]);
        }

        $title = $request->input("title");
        $description = $request->input("description");
        $rate = $request->input("rate");

        $user = Auth::user();

        Rate::create([
            "title" => $title,
            "description" => $description,
            "rate" => $rate,
            "user_id" => $user->id,
            "order_id" => $order_id,
            "receiver_id" => $receiver_id
        ]);

        return redirect()->route("main");
    }

    function createReport(Request $request) {
        $to_id = $request->input("to_id");

        return $this->renderView("createReport", ["to_id" => $to_id]);
    }

    function createReportPost(Request $request) {
        $validated = $request->validate([
            "title" => "required|string|max:255",
            "description" => "string|max:1000",
            "type" => "required|max:255",
            "to_id" => "required|exists:users,id",
        ], [
            "title.required" => "Заголовок обязателен",
            "title.string" => "Заголовок должен быть строкой",
            "title.max" => "Заголовок не должен превышать 255 символов",
            "description.string" => "Описание должно быть строкой",
            "description.max" => "Описание не должно превышать 1000 символов",
            "type.required" => "Тип жалобы обязателен",
            "type.max" => "Тип жалобы не должен превышать 255 символов",
            "to_id.required" => "ID пользователя обязателен",
            "to_id.exists" => "Пользователь с таким ID не существует",
        ]);

        $user = Auth::user();

        Report::create([
            "title" => $request->input("title"),
            "description" => $request->input("description"),
            "type" => $request->input("type"),
            "from_id" => $user->id,
            "to_id" => $request->input("to_id")
        ]);

        return redirect()->route("main");
    }
}
