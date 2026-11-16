<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Delivier;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    protected $viewPath = "guest/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    function guest() {
        return $this->renderView("guest");
    }

    function register() {
        return $this->renderView("register");
    }

    function registerPost(Request $request) {
        $name = $request->input("name");
        $password = $request->input("password");

        if (User::where("name", $name)->exists()) {
            return back()->withErrors(["Пользователь с таким именем уже существует"]);
        }

        User::create([
            "name" => $name,
            "password" => Hash::make($password)
        ]);

        $credentials = ["name" => $name, "password" => $password];

        if (Auth::attempt($credentials)) {
            return redirect()->route("main");
        }

        return back()->withErrors(["Неверное имя или пароль"]);
    }

    function login() {
        return $this->renderView("login");
    }

    function loginPost(Request $request) {
        $name = $request->input("name");
        $password = $request->input("password");

        $credentials = ["name" => $name, "password" => $password];

        if (Auth::attempt($credentials)) {
            return redirect()->route("main");
        }

        return back()->withErrors(["Неверное имя или пароль"]);
    }
    function loginPersonal() {
        return $this->renderView("personalLogin");
    }
    function loginPersonalPost(Request $request) {
        $name = $request->input("name");
        $password = $request->input("password");

        $role = $request->input("role");

        $credentials = ["name" => $name, "password" => $password];

        switch ($role) {
            case "none":
                return redirect()->route("personalLogin");
            
            case "admin":
                if (Auth::guard("admin")->attempt($credentials)) {
                    return redirect()->route("adminPanel");
                }
            return redirect()->route("personalLogin");

            case "assistant":
                if (Auth::guard("assistant")->attempt($credentials)) {
                    return redirect()->route("assistantPanel");
                }
                return redirect()->route("personalLogin");

            case "delivier":
                if (Auth::guard("delivier")->attempt($credentials)) {
                    return redirect()->route("delivierPanel");
                }
                return redirect()->route("personalLogin");
                
            default:
                return redirect()->route("personalLogin");
        }
        return back()->withErrors(["Неверное имя или пароль"]);
    }

    function logout() {
        Auth::logout();

        return redirect()->route("guest");
    }
}
