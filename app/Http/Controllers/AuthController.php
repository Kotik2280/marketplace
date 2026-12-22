<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Delivier;
use App\Models\Moder;
use App\Models\Report;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\DB;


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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'Имя обязательно для заполнения',
            'name.string' => 'Имя должно быть строкой',
            'name.max' => 'Имя не должно превышать 255 символов',
            'password.required' => 'Пароль обязателен для заполнения',
            'password.string' => 'Пароль должен быть строкой',
            'password.min' => 'Пароль должен содержать не менее 6 символов',
        ]);    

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
            $user = User::where("name", $name)->first();

            $hasAcceptedReports = Report::where(['to_id' => $user->id, 'status' => 'accepted'])->exists();

            if ($hasAcceptedReports) {
                Auth::logout();

                return redirect()->route("login")->withErrors(["Ваш аккаунт заблокирован по решению модератора."]);
            }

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
                return redirect()->route("personalLogin")->withErrors("Необходимо выбрать роль");
            
            case "admin":
                if (Auth::guard("admin")->attempt($credentials)) {
                    return redirect()->route("adminPanel");
                }
                return redirect()->route("personalLogin")->withErrors("Неверное имя или пароль");

            case "assistant":
                if (Auth::guard("assistant")->attempt($credentials)) {
                    return redirect()->route("assistantPanel");
                }
                return redirect()->route("personalLogin")->withErrors("Неверное имя или пароль");

            case "delivier":
                if (Auth::guard("delivier")->attempt($credentials)) {
                    return redirect()->route("delivierPanel");
                }
                return redirect()->route("personalLogin")->withErrors("Неверное имя или пароль");

            case "moder":
                if (Auth::guard("moder")->attempt($credentials)) {
                    return redirect()->route("moderPanel");
                }
                return redirect()->route("personalLogin")->withErrors("Неверное имя или пароль");
                
            default:
                return redirect()->route("personalLogin")->withErrors("Выбрана некорректная роль");
        }
    }

    function logout(Request $request) {
        Auth::logout();

        DB::table('sessions')
            ->where('id', $request->session()->getId())
            ->update(['guard' => null]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("guest");
    }
}
