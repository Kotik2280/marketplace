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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0.01',
            'sending_address' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'name.required' => 'Название обязательно для заполнения',
            'name.string' => 'Название должно быть строкой',
            'name.max' => 'Название не должно превышать 255 символов',
            'description.required' => 'Описание обязательно для заполнения',
            'description.string' => 'Описание должно быть строкой',
            'description.max' => 'Описание не должно превышать 1000 символов',
            'price.required' => 'Цена обязательна для заполнения',
            'price.numeric' => 'Цена должна быть числом',
            'price.min' => 'Цена должна быть положительной',
            'sending_address.required' => 'Адрес отправки обязателен для заполнения',
            'sending_address.string' => 'Адрес отправки должен быть строкой',
            'image.required' => 'Изображение обязательно для заполнения',
            'image.image' => 'Загруженный файл должен быть изображением',
            'image.mimes' => 'Изображение должно быть в формате: jpg, jpeg, png, webp',
            'image.max' => 'Размер изображения не должен превышать 20480 килобайт',
        ]);

        $name = $request->input("name");
        $description = $request->input("description");
        $price = $request->input("price");
        $user_id = Auth::user()->id;
        $sending_address = $request->input("sending_address");        

        $path = $request->file("image")->store("products", "public");

        Product::create([
            "name" => $name, 
            "description" => $description, 
            "price" => $price * 100,
            "user_id" => $user_id,
            "sending_address" => $sending_address,
            "image_path" => $path
        ]);

        return redirect()->route("main");
    }

    function showProduct($id) {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        $seller = $product->user;

        if (!$product) {
            return redirect()->route("main")->withErrors("Этого продавца не существует");
        }

        return $this->renderView("showProduct", ["product" => $product, "seller" => $seller]);
    }

    function editProduct($id) {
        $product = Product::find($id);

        if ($product === null) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        $user = Auth::user();

        if ($user->cannot("update", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете изменить этот товар");
        }

        return $this->renderView("editProduct", ["product" => $product]);
    }

    function editProductPost(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0.01',
            'sending_address' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'name.required' => 'Название обязательно для заполнения',
            'name.string' => 'Название должно быть строкой',
            'name.max' => 'Название не должно превышать 255 символов',
            'description.required' => 'Описание обязательно для заполнения',
            'description.string' => 'Описание должно быть строкой',
            'description.max' => 'Описание не должно превышать 1000 символов',
            'price.required' => 'Цена обязательна для заполнения',
            'price.numeric' => 'Цена должна быть числом',
            'price.min' => 'Цена должна быть положительной',
            'sending_address.required' => 'Адрес отправки обязателен для заполнения',
            'sending_address.string' => 'Адрес отправки должен быть строкой',
            'image.required' => 'Изображение обязательно для заполнения',
            'image.image' => 'Загруженный файл должен быть изображением',
            'image.mimes' => 'Изображение должно быть в формате: jpg, jpeg, png, webp',
            'image.max' => 'Размер изображения не должен превышать 20480 килобайт',
        ]);

        $id = $request->input("id");
        $product = Product::find($id);

        if ($product === null) {
            return redirect()->route("main")->withErrors("Этого товара не существует");
        }

        $user = Auth::user();

        if ($user->cannot("update", $product)) {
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
                "price" => $price * 100,
                "sending_address" => $sending_address,
                "image_path" => $image_path
            ]);
        }
        else {
            $product->update([
                "name" => $name,
                "description" => $description,
                "price" => $price * 100,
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
            return redirect()->route("main")->withErrors("Пункт выдачи не найден. Пожалуйста, укажите его в профиле.");
        }

        if ($buyer->cannot("buy", $product)) {
            return redirect()->route("main")->withErrors("Вы не можете купить свой товар.");
        }
        
        if ($product->order) {
            return redirect()->route("main")->withErrors("Товар уже куплен.");
        }

        $transfer = $buyer->safePay($product);

        if ($transfer === null) {
            return redirect()->route("main")->withErrors(["Недостаточно средств. Пополните счёт"]);
        }

        $status = "preparing";

        $order = Order::create([
            "from_user_id" => $seller->id,
            "to_user_id" => $buyer->id,
            "product_id" => $productId,
            "pick_up_point_id" => $pickUpPoint?->id,
            "status" => $status
        ]);

        if (!$order) {
            return redirect()->route("main")->withErrors("Ошибка при оформлении заказа.");
        }

        return redirect()->route("main");
    }
}