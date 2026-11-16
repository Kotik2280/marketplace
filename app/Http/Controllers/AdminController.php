<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Models\PickUpPoint;
use App\Models\Assistant;
use App\Models\Delivier;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    protected $viewPath = "admin/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function adminPanel() {
        // if (Gate::denies("admin")) {
        //     abort(403, "Недостаточно полномочий для доступа к этой странице.");
        // }

        $userName = Auth::user("admin")->name;

        $pickUpPoints = PickUpPoint::all();

        $deliviers = Delivier::all();

        return $this->renderView("adminPanel", ["pickUpPoints" => $pickUpPoints, "deliviers" => $deliviers, "userName" => $userName]);
    }

    public function addDelivier() {
        return $this->renderView("addDelivier");
    }

    public function addDelivierPost(Request $request) {
        $name = $request->input("name");
        $password = $request->input("password");

        Delivier::create([
            "name" => $name, 
            "password" => Hash::make($password)
        ]);

        return redirect()->route("adminPanel");
    }

    public function deleteDelivierPost(Request $request) {
        $id = $request->input("id");

        $delivier = Delivier::find($id);
        $delivier->delete();

        return redirect()->route("adminPanel");
    }

    public function addAssistant() {
        $pickUpPointId = request()->input("pickUpPointId");

        return $this->renderView("addAssistant", ["pickUpPointId" => $pickUpPointId]);
    }

    public function addAssistantPost(Request $request) {
        $pickUpPointId = $request->input("pickUpPointId");

        $assistantName = $request->input("name");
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
        $assistant->delete($assistantId);

        return redirect()->route("adminPanel");
    }

    public function addPickUpPoint() {
        if (Auth::user()->can("create", PickUpPoint::class)) {
            return $this->renderView("addPickUpPoint");
        }
        
        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }

    public function addPickUpPointPost(Request $request) {
        if (Auth::user()->can("create", PickUpPoint::class)) {
            $address = $request->input("address");

            PickUpPoint::create([
                "address" => $address
            ]);

            return redirect()->route("adminPanel");
        }

        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }

    public function editPickUpPoint() {
        $id = request()->input("id");

        $pickUpPoint = PickUpPoint::find($id);

        if (Auth::user()->can("update", $pickUpPoint)) {
            return $this->renderView("editPickUpPoint", ["pickUpPoint" => $pickUpPoint]);
        }

        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }

    public function editPickUpPointPost(Request $request) {
        $id = $request->input("id");
        $pickUpPoint = PickUpPoint::find($id);

        if (Auth::user()->can("update", $pickUpPoint)) {
            $address = $request->input("address");

            $pickUpPoint->update([
                "address" => $address
            ]);

            return redirect()->route("adminPanel");
        }

        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }

    public function deletePickUpPointPost(Request $request) {
        $id = $request->input("id");
        $pickUpPoint = PickUpPoint::find($id);

        $assistant = $pickUpPoint->assistant;

        if (Auth::user()->can("delete", $pickUpPoint)) {
            $assistant->delete();
            $pickUpPoint->delete();
            return redirect()->route("adminPanel");
        }

        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }
}
