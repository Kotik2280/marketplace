<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    function index() {
        $user = Auth::user();
        $products = Product::all();

        return view("index", ["products" => $products, "user" => $user]);
    }

    function createProduct() {
        return view("createProduct");
    }

    function createProductPost(Request $request) {
        $name = $request->input("name");
        $description = $request->input("description");
        $price = $request->input("price");
        $user_id = Auth::user()->id;

        Product::create([
            "name" => $name, 
            "description" => $description, 
            "price" => $price,
            "user_id" => $user_id
        ]);

        return redirect()->route("main");
    }

    function showProduct($id) {
        $product = Product::find($id);

        return view("showProduct", ["product" => $product]);
    }

    function editProduct($id) {
        $product = Product::find($id);

        return view("editProduct", ["product" => $product]);
    }

    function editProductPost(Request $request) {
        $id = $request->input("id");
        $name = $request->input("name");
        $description = $request->input("description");
        $price = $request->input("price");

        $product = Product::find($id);

        $product->update([
            "name" => $name,
            "description" => $description,
            "price" => $price
        ]);

        return redirect()->route("main");
    }

    function deleteProduct(Request $request) {
        $deleteId = $request->input("id");
        $product = Product::find($deleteId);

        $product->delete();

        return redirect()->route("main");
    }

    function profile($id) {
        $user = User::find($id);

        return view("profile", ["user" => $user]);
    }
}
