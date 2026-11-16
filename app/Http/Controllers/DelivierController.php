<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DelivierController extends Controller
{
    protected $viewPath = "delivier/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function delivierPanel(Request $request) {
        $delivier = $request->user("delivier");

        return $this->renderView("delivierPanel", ["delivier" => $delivier]);
    }
}
