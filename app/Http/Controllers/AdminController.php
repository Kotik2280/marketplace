<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\PickUpPoint;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    protected $viewPath = "admin/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function adminPanel() {
        if (Gate::denies("admin")) {
            abort(403, "Недостаточно полномочий для доступа к этой странице.");
        }

        $userName = Auth::user()->name;

        $pickUpPoints = PickUpPoint::all();

        return $this->renderView("adminPanel", ["pickUpPoints" => $pickUpPoints, "userName" => $userName]);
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

        if (Auth::user()->can("delete", $pickUpPoint)) {
            $pickUpPoint->delete();
            return redirect()->route("adminPanel");
        }

        abort(403, "Недостаточно полномочий для доступа к этой странице.");
    }
}
