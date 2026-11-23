<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\PickUpPoint;
use App\Models\Order;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $viewPath = "product/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    function index() {
        $user = Auth::user();
        $products = Product::all();

        return $this->renderView("index", ["products" => $products, "user" => $user]);
    }

    function createProduct() {
        return $this->renderView("createProduct");
    }

    function createProductPost(Request $request) {
        $name = $request->input("name");
        $description = $request->input("description");
        $price = $request->input("price");
        $user_id = Auth::user()->id;
        $sending_address = $request->input("sending_address");

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file("image")->store("products", "public");

        Product::create([
            "name" => $name, 
            "description" => $description, 
            "price" => $price,
            "user_id" => $user_id,
            "sending_address" => $sending_address,
            "image_path" => $path
        ]);

        return redirect()->route("main");
    }

    function showProduct($id) {
        $product = Product::find($id);
        $seller = $product->user;

        return $this->renderView("showProduct", ["product" => $product, "seller" => $seller]);
    }

    function editProduct($id) {
        $product = Product::find($id);

        if ($product === null) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        if (Auth::user()->cannot("update", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете изменить этот товар");
        }

        return $this->renderView("editProduct", ["product" => $product]);
    }

    function editProductPost(Request $request) {
        $id = $request->input("id");
        $product = Product::find($id);

        if ($product === null) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        if (Auth::user()->cannot("update", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете изменить этот товар");
        }

        $name = $request->input("name");
        $description = $request->input("description");
        $price = $request->input("price");
        $sending_address = $request->input("sending_address");
        $image_path = null;

        if ($request->file("image")) {
            $image_path = $request->file("image")->store("products", "public");
        }
        
        if ($image_path) {
            Storage::disk("public")->delete($product->image_path);

            $product->update([
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "sending_address" => $sending_address,
                "image_path" => $image_path
            ]);
        }
        else {
            $product->update([
                "name" => $name,
                "description" => $description,
                "price" => $price,
                "sending_address" => $sending_address
            ]);
        }

        return redirect()->route("main");
    }

    function deleteProduct(Request $request) {
        $deleteId = $request->input("id");
        $product = Product::find($deleteId);

        if ($product === null) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        if (Auth::user()->cannot("delete", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете удалить этот товар");
        }

        Storage::disk("public")->delete($product->image_path);

        $product->delete();

        return redirect()->route("main");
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
    function buyPost(Request $request) {
        $productId = $request->input("productId");
        $sellerId = $request->input("sellerId");

        $buyer = Auth::user();

        $seller = User::find($sellerId);

        $product = Product::find($productId);

        $pickUpPoint = $buyer->pickUpPoint;

        if ($buyer === null) {
            return redirect()->route("main")->withErrors("Покупатель не найден.");
        }

        if ($seller === null) {
            return redirect()->route("main")->withErrors("Продавец не найден.");
        }

        if ($product === null) {
            return redirect()->route("main")->withErrors("Продукт не найден.");
        }

        if ($pickUpPoint === null) {
            return redirect()->route("main")->withErrors("Пункт выдачи не найден.");
        }

        if ($buyer->cannot("buy", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете купить свой товар.");
        }
        
        if ($product->order) {
            return redirect()->route("main")->withErrors("Товар уже куплен.");
        }

        $status = "preparing";

        $order = Order::create([
            "from_user_id" => $seller->id,
            "to_user_id" => $buyer->id,
            "product_id" => $productId,
            "pick_up_point_id" => $pickUpPoint?->id,
            "status" => $status
        ]);

        return redirect()->route("main");
    }
}