<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Models\PickUpPoint;
use App\Models\Assistant;
use App\Models\Delivier;
use App\Models\Moder;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    protected $viewPath = "admin/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function adminPanel() {
        $userName = Auth::user("admin")->name;

        $pickUpPoints = PickUpPoint::all();

        $deliviers = Delivier::all();

        $moders = Moder::all();

        return $this->renderView("adminPanel", ["pickUpPoints" => $pickUpPoints, "deliviers" => $deliviers, "userName" => $userName, "moders" => $moders]);
    }
    public function addModer() {
        return $this->renderView("addModer");
    }
    public function addModerPost(Request $request) {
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

        $moder = Moder::where(["name" => $name])->exists();

        if ($moder) {
            return $this->redirect()->route("adminPanel")->withErrors(["Модератор с таким именем уже существует"]);
        }

        Moder::create([
            "name" => $name, 
            "password" => Hash::make($password)
        ]);

        return redirect()->route("adminPanel");
    }

    public function deleteModerPost(Request $request) {
        $id = $request->input("id");

        $moder = Moder::find($id);

        if (!$moder) {
            return $this->redirect()->route("adminPanel")->withErrors(["Модератор не найден"]);
        }

        $moder->delete();

        return redirect()->route("adminPanel");
    }

    public function addDelivier() {
        return $this->renderView("addDelivier");
    }

    public function addDelivierPost(Request $request) {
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

        $delivier = Delivier::where(["name" => $name])->exists();

        if ($delivier) {
            return $this->redirect()->route("adminPanel")->withErrors(["Доставщик с таким именем уже существует"]);
        }

        Delivier::create([
            "name" => $name, 
            "password" => Hash::make($password)
        ]);

        return redirect()->route("adminPanel");
    }

    public function deleteDelivierPost(Request $request) {
        $id = $request->input("id");

        $delivier = Delivier::find($id);

        if (!$delivier) {
            return $this->redirect()->route("adminPanel")->withErrors(["Доставщик не найден"]);
        }

        $delivier->delete();

        return redirect()->route("adminPanel");
    }

    public function addAssistant() {
        $pickUpPointId = request()->input("pickUpPointId");

        if (!PickUpPoint::find($pickUpPointId)) {
            return $this->redirect()->route("adminPanel")->withErrors(["Пункт выдачи не найден"]);
        }

        return $this->renderView("addAssistant", ["pickUpPointId" => $pickUpPointId]);
    }

    public function addAssistantPost(Request $request) {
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

        $pickUpPointId = $request->input("pickUpPointId");

        if (!PickUpPoint::find($pickUpPointId)) {
            return $this->redirect()->route("adminPanel")->withErrors(["Пункт выдачи не найден"]);
        }

        $assistantName = $request->input("name");

        if (Assistant::where(["name" => $assistantName])->exists()) {
            return $this->redirect()->route("adminPanel")->withErrors(["Сотрудник ПВЗ с таким именем уже существует"]);
        }

        $assistantPassword = $request->input("password");

        Assistant::create([
            "name" => $assistantName,
            "password" => Hash::make($assistantPassword),
            "pick_up_point_id" => $pickUpPointId
        ]);

        return redirect()->route("adminPanel");
    }

    public function deleteAssistantPost(Request $request) {
        $assistantId = $request->input("assistantId");

        $assistant = Assistant::find($assistantId);

        if (!$assistant) {
            return $this->redirect()->route("adminPanel")->withErrors(["Такого сотрудника ПВЗ не существует"]);
        }

        $assistant->delete($assistantId);

        return redirect()->route("adminPanel");
    }

    public function addPickUpPoint() {
        return $this->renderView("addPickUpPoint");
    }

    public function addPickUpPointPost(Request $request) {
        $validated = $request->validate([
            'address' => 'required|string'
        ], [
            'address.required' => 'Адресс обязателен для заполнения',
            'address.string' => 'Адресс должен быть строкой'
        ]);    

        $address = $request->input("address");

        PickUpPoint::create([
            "address" => $address
        ]);

        return redirect()->route("adminPanel");
    }

    public function editPickUpPoint() {
        $id = request()->input("id");

        $pickUpPoint = PickUpPoint::find($id);

        return $this->renderView("editPickUpPoint", ["pickUpPoint" => $pickUpPoint]);
    }

    public function editPickUpPointPost(Request $request) {
        $validated = $request->validate([
            'address' => 'required|string'
        ], [
            'address.required' => 'Адресс обязателен для заполнения',
            'address.string' => 'Адресс должен быть строкой'
        ]);

        $id = $request->input("id");

        $pickUpPoint = PickUpPoint::find($id);

        if (!PickUpPoint::find($pickUpPointId)) {
            return $this->redirect()->route("adminPanel")->withErrors(["Пункт выдачи не найден"]);
        }

        $address = $request->input("address");

        $validated = $request->validate([
            'address' => 'required|string'
        ], [
            'address.required' => 'Адресс обязателен для заполнения',
            'address.string' => 'Адресс должен быть строкой'
        ]);

        $pickUpPoint->update([
            "address" => $address
        ]);

        return redirect()->route("adminPanel");
    }

    public function deletePickUpPointPost(Request $request) {
        $id = $request->input("id");
        $pickUpPoint = PickUpPoint::find($id);

        if (!PickUpPoint::find($pickUpPointId)) {
            return $this->redirect()->route("adminPanel")->withErrors(["Пункт выдачи не найден"]);
        }

        if (!$pickUpPoint) {
            return $this->redirect()->route("adminPanel")->withErrors(["Пункт выдачи не найден"]);
        }

        $assistant = $pickUpPoint->assistant;

        if ($assistant) {
            $assistant->delete();
        }

        $pickUpPoint->delete();

        return redirect()->route("adminPanel");
    }
}
