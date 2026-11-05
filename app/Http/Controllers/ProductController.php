<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\PickUpPoint;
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

        Product::create([
            "name" => $name, 
            "description" => $description, 
            "price" => $price,
            "user_id" => $user_id,
            "sending_address" => $sending_address
        ]);

        return redirect()->route("main");
    }

    function showProduct($id) {
        $product = Product::find($id);

        return $this->renderView("showProduct", ["product" => $product]);
    }

    function editProduct($id) {
        $product = Product::find($id);

        if ($product !== null) {
            if (Auth::user()->can("update", $product)) {
                return $this->renderView("editProduct", ["product" => $product]);
            }
        }

        return redirect()->route("main");
    }

    function editProductPost(Request $request) {
        $id = $request->input("id");
        $product = Product::find($id);

        if ($product !== null) {
            if (Auth::user()->can("update", $product)) {
                $name = $request->input("name");
                $description = $request->input("description");
                $price = $request->input("price");
                $sending_address = $request->input("sending_address");

                $product->update([
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "sending_address" => $sending_address
                ]);
            }
        }

        return redirect()->route("main");
    }

    function deleteProduct(Request $request) {
        $deleteId = $request->input("id");
        $product = Product::find($deleteId);

        if ($product !== null) {
            if (Auth::user()->can("delete", $product)) {
                $product->delete();
            }
        }

        return redirect()->route("main");
    }

    function selectPickUpPoint(Request $request) {
        $pickUpPointId = $request->input("pickUpPoint");
        $pickUpPoint = PickUpPoint::find($pickUpPointId);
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

    function profile($id) {
        $user = User::find($id);

        if ($user === null) {
            redirect()->route("main");
        }

        $isCurrentUser = Auth::user()->id === $user->id;

        $pickUpPoints = PickUpPoint::all();

        $selectedPickUpPointId = $user->pickUpPoint?->id;

        return $this->renderView("profile", ["user" => $user, "isCurrentUser" => $isCurrentUser, "pickUpPoints" => $pickUpPoints, "selectedPickUpPointId" => $selectedPickUpPointId]);
    }
    // function buy($productId, $sellerId) {
    //     $buyer = Auth::user();

    //     $seller = User::find($sellerId);

    //     $product = Products::find($productId);

    //     $address = 
    // }
}
