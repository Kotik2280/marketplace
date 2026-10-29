<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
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
    function loginAdmin() {
        return $this->renderView("personalLogin");
    }
    function loginAdminPost(Request $request) {
        $name = $request->input("name");
        $password = $request->input("password");

        $credentials = ["name" => $name, "password" => $password];

        if (Auth::attempt($credentials)) {
            Auth::user()->assignRole("admin");

            return redirect()->route("adminPanel");
        }

        return back()->withErrors(["Неверное имя или пароль"]);
    }

    function logout() {
        if (Auth::user()->hasRole("admin")) {
            Auth::user()->removeRole("admin");
        }

        Auth::logout();

        return redirect()->route("guest");
    }
}
